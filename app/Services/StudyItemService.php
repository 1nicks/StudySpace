<?php

namespace App\Services;

use App\Enums\StudyItemType;
use App\Models\StudyItem;
use App\Models\Subject;
use App\Models\User;
use App\Support\MaterialFiles;
use Closure;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Organização dos itens pessoais de cada usuário em uma disciplina.
 */
class StudyItemService
{
    /**
     * Quantas pastas podem ficar uma dentro da outra.
     */
    public const MAX_DEPTH = 5;

    /**
     * Espaço de cada conta para documentos, em bytes.
     */
    public static function quotaBytes(): int
    {
        return config('studyspace.study_storage_quota_mb') * 1024 * 1024;
    }

    /**
     * Quanto os documentos da pessoa ocupam, em todas as disciplinas. Os removidos
     * contam, porque o arquivo continua no disco e pode ser restaurado.
     */
    public function usedBytes(User $owner): int
    {
        return (int) StudyItem::withTrashed()->whereBelongsTo($owner, 'owner')->sum('file_size');
    }

    /**
     * Pastas em que o item pode ficar, no formato [id => caminho].
     *
     * Ficam de fora as pastas removidas, a própria pasta movida, o que está
     * dentro dela e os destinos que passariam do limite de níveis.
     *
     * @return array<int, string>
     */
    public function destinations(User $owner, Subject $subject, StudyItemType $type, ?StudyItem $moving = null): array
    {
        $folders = StudyItem::withTrashed()
            ->whereBelongsTo($owner, 'owner')
            ->whereBelongsTo($subject)
            ->where('type', StudyItemType::Folder)
            ->orderBy('name')
            ->get()
            ->groupBy(fn (StudyItem $folder) => $folder->parent_id ?? 0);

        $levels = $type === StudyItemType::Folder ? $this->levels($folders, $moving?->id) : 0;
        $destinations = [];

        $walk = function (int $parentId, int $depth, string $path) use (&$walk, &$destinations, $folders, $levels, $moving): void {
            foreach ($folders->get($parentId, []) as $folder) {
                if ($folder->trashed() || $folder->id === $moving?->id) {
                    continue;
                }

                $folderPath = $path === '' ? $folder->name : "{$path} / {$folder->name}";

                if ($depth + $levels <= self::MAX_DEPTH) {
                    $destinations[$folder->id] = $folderPath;
                }

                $walk($folder->id, $depth + 1, $folderPath);
            }
        };

        $walk(0, 1, '');

        return $destinations;
    }

    /**
     * @param  array{name?: string|null, parent_id?: int|string|null, content?: string|null, file?: UploadedFile}  $data
     */
    public function create(User $owner, Subject $subject, StudyItemType $type, array $data): StudyItem
    {
        $item = new StudyItem;
        $item->user_id = $owner->id;
        $item->subject_id = $subject->id;
        $item->type = $type;

        return $this->save($item, $data);
    }

    /**
     * @param  array{name: string, parent_id?: int|string|null, content?: string|null}  $data
     */
    public function update(StudyItem $item, array $data): StudyItem
    {
        return $this->save($item, $data);
    }

    /**
     * Só o próprio item é marcado. O que está em uma pasta removida some junto,
     * e volta do mesmo jeito quando ela é restaurada.
     */
    public function remove(StudyItem $item): void
    {
        $item->delete();
    }

    /**
     * Se a pasta de origem também foi removida, o item volta para fora das pastas.
     */
    public function restore(StudyItem $item): StudyItem
    {
        return $this->whileLocked($item->owner, function () use ($item) {
            if ($item->parent && ! $item->parent->isAvailable()) {
                $item->parent()->dissociate();
            }

            $item->restore();

            return $item;
        });
    }

    /**
     * @param  array{name?: string|null, parent_id?: int|string|null, content?: string|null, file?: UploadedFile}  $data
     */
    private function save(StudyItem $item, array $data): StudyItem
    {
        return $this->whileLocked($item->owner, function () use ($item, $data) {
            $parentId = isset($data['parent_id']) ? (int) $data['parent_id'] : null;

            if ($parentId !== null && ! array_key_exists($parentId, $this->destinations($item->owner, $item->subject, $item->type, $item->exists ? $item : null))) {
                throw ValidationException::withMessages(['parent_id' => 'Escolha uma pasta da lista.']);
            }

            if ($item->isDocument() && ! $item->exists) {
                $this->ensureFits($item->owner, $data['file']);
                $item->forceFill(MaterialFiles::store($data['file'], 'study-items'));
            }

            // Documento sem nome usa o nome do arquivo.
            $item->name = $data['name'] ?? Str::limit(pathinfo($item->file_name, PATHINFO_FILENAME), 150, '');
            $item->parent_id = $parentId;

            if ($item->isNote()) {
                $item->content = $data['content'] ?? null;
            }

            $item->save();

            return $item;
        });
    }

    /**
     * Precisa rodar com o dono bloqueado, para dois envios simultâneos não
     * usarem o mesmo espaço livre.
     */
    private function ensureFits(User $owner, UploadedFile $file): void
    {
        $used = $this->usedBytes($owner);

        if ($used + $file->getSize() > self::quotaBytes()) {
            throw ValidationException::withMessages(['file' => 'O arquivo não cabe no seu espaço de '.MaterialFiles::formatSize(self::quotaBytes())
                .'. Você já usa '.MaterialFiles::formatSize($used).', contando os documentos removidos.']);
        }
    }

    /**
     * Faz uma gravação por vez para cada dono. Sem isso, dois pedidos simultâneos
     * poderiam colocar uma pasta dentro da outra ou passar do limite de espaço.
     *
     * @template T
     *
     * @param  Closure(): T  $callback
     * @return T
     */
    private function whileLocked(User $owner, Closure $callback): mixed
    {
        return DB::transaction(function () use ($owner, $callback) {
            User::whereKey($owner->id)->lockForUpdate()->first();

            return $callback();
        });
    }

    /**
     * Níveis que a pasta ocupa, contando ela. As removidas entram na conta,
     * porque podem ser restauradas.
     *
     * @param  Collection<int, Collection<int, StudyItem>>  $folders
     */
    private function levels(Collection $folders, ?int $folderId): int
    {
        if ($folderId === null) {
            return 1;
        }

        return 1 + (int) collect($folders->get($folderId, []))
            ->max(fn (StudyItem $folder) => $this->levels($folders, $folder->id));
    }
}
