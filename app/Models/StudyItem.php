<?php

namespace App\Models;

use App\Enums\ShareStatus;
use App\Enums\StudyItemType;
use App\Support\MaterialFiles;
use Database\Factories\StudyItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Pasta, documento ou nota que um usuário guarda em uma disciplina.
 *
 * SoftDeletes marca o item como removido sem apagar o registro nem o arquivo.
 */
#[Fillable(['name', 'content'])]
class StudyItem extends Model
{
    /** @use HasFactory<StudyItemFactory> */
    use HasFactory, SoftDeletes;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => StudyItemType::class,
            'file_size' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return BelongsTo<Subject, $this>
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Inclui a pasta removida, porque ela também esconde o que há dentro.
     *
     * @return BelongsTo<StudyItem, $this>
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id')->withTrashed();
    }

    /**
     * @return HasMany<StudyItem, $this>
     */
    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    /**
     * @return HasMany<StudyItemShare, $this>
     */
    public function shares(): HasMany
    {
        return $this->hasMany(StudyItemShare::class);
    }

    /**
     * Pastas primeiro, em ordem alfabética, com o que a lista mostra de cada item.
     *
     * @param  Builder<StudyItem>  $query
     */
    public function scopeListed(Builder $query): void
    {
        $query
            ->select(['id', 'user_id', 'subject_id', 'parent_id', 'type', 'name', 'file_name', 'file_size', 'created_at', 'updated_at', 'deleted_at'])
            ->withCount([
                'children',
                'shares as accepted_shares_count' => fn ($query) => $query->where('status', ShareStatus::Accepted),
                'shares as pending_shares_count' => fn ($query) => $query->where('status', ShareStatus::Pending),
            ])
            ->orderByRaw('case when type = ? then 0 else 1 end', [StudyItemType::Folder->value])
            ->orderBy('name')
            ->orderBy('id');
    }

    /**
     * Itens do usuário que estão fora de pastas em uma disciplina.
     *
     * @return EloquentCollection<int, StudyItem>
     */
    public static function listFor(User $owner, Subject $subject): EloquentCollection
    {
        return self::query()
            ->whereBelongsTo($owner, 'owner')
            ->whereBelongsTo($subject)
            ->whereNull('parent_id')
            ->listed()
            ->get();
    }

    /**
     * O que o usuário removeu de uma disciplina.
     *
     * @return Builder<StudyItem>
     */
    public static function removedBy(User $owner, Subject $subject): Builder
    {
        return self::onlyTrashed()->whereBelongsTo($owner, 'owner')->whereBelongsTo($subject);
    }

    public function isFolder(): bool
    {
        return $this->type === StudyItemType::Folder;
    }

    public function isDocument(): bool
    {
        return $this->type === StudyItemType::Document;
    }

    public function isNote(): bool
    {
        return $this->type === StudyItemType::Note;
    }

    /**
     * Pastas que contêm o item, da mais externa à mais próxima.
     *
     * @return Collection<int, StudyItem>
     */
    public function ancestors(): Collection
    {
        $ancestors = collect();

        for ($folder = $this->parent; $folder !== null; $folder = $folder->parent) {
            $ancestors->prepend($folder);
        }

        return $ancestors;
    }

    /**
     * Um item só está disponível se nem ele nem uma pasta acima foi removida.
     */
    public function isAvailable(): bool
    {
        return ! $this->trashed()
            && $this->ancestors()->every(fn (StudyItem $folder) => ! $folder->trashed());
    }

    /**
     * O que a pessoa precisa saber antes de abrir: quantos itens a pasta tem, o
     * formato e o tamanho do documento, e a data.
     */
    public function summary(): string
    {
        return match ($this->type) {
            StudyItemType::Folder => match ($count = $this->children_count ?? $this->children()->count()) {
                0 => 'Pasta vazia',
                1 => 'Pasta com 1 item',
                default => "Pasta com {$count} itens",
            },
            StudyItemType::Document => $this->fileSummary().', enviado em '.$this->created_at->format('d/m/Y'),
            StudyItemType::Note => 'Nota de '.$this->updated_at->format('d/m/Y'),
        };
    }

    /**
     * Quem vê o item, para o dono. Os convites aceitos e pendentes vêm de scopeListed.
     */
    public function audienceSummary(bool $folderIsShared = false): string
    {
        $accepted = (int) $this->accepted_shares_count;
        $pending = (int) $this->pending_shares_count;

        $audience = match (true) {
            $folderIsShared => 'Compartilhado pela pasta',
            $accepted === 0 => 'Só você vê',
            $accepted === 1 => 'Compartilhado com 1 pessoa',
            default => "Compartilhado com {$accepted} pessoas",
        };

        return $pending === 0
            ? $audience
            : $audience.', '.($pending === 1 ? '1 convite aguardando' : "{$pending} convites aguardando");
    }

    /**
     * Nome do arquivo no download: o nome do item, com a extensão do arquivo enviado.
     */
    public function downloadName(): string
    {
        $extension = pathinfo($this->file_name, PATHINFO_EXTENSION);
        // Barras e quebras de linha não são aceitas em nome de arquivo.
        $name = preg_replace('/[[:cntrl:]\/\\\\]/u', '-', $this->name);

        return Str::endsWith(Str::lower($name), ".{$extension}") ? $name : "{$name}.{$extension}";
    }

    private function fileSummary(): string
    {
        return Str::upper(pathinfo($this->file_name, PATHINFO_EXTENSION)).', '.MaterialFiles::formatSize($this->file_size);
    }
}
