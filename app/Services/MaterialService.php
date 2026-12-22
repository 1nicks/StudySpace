<?php

namespace App\Services;

use App\Enums\MaterialType;
use App\Models\Material;
use App\Models\Subject;
use App\Support\MaterialFiles;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class MaterialService
{
    /**
     * O material novo entra no fim da lista da disciplina.
     *
     * @param  array{type: string, title: string, description?: ?string, url?: string, content?: string, file?: UploadedFile}  $data
     */
    public function create(Subject $subject, array $data): Material
    {
        $material = new Material;
        $material->subject()->associate($subject);
        $material->type = MaterialType::from($data['type']);
        $this->fill($material, $data);

        DB::transaction(function () use ($material, $subject) {
            $this->lock($subject);
            $material->position = (int) $subject->materials()->max('position') + 1;
            $material->save();
        });

        return $material;
    }

    /**
     * O tipo não muda depois do cadastro. Sem arquivo novo, o atual continua.
     *
     * @param  array{title: string, description?: ?string, url?: string, content?: string, file?: ?UploadedFile}  $data
     */
    public function update(Material $material, array $data): Material
    {
        $this->fill($material, $data);
        $material->save();

        return $material;
    }

    public function changeStatus(Material $material, bool $isActive): Material
    {
        $material->is_active = $isActive;
        $material->save();

        return $material;
    }

    /**
     * Troca o material de lugar com o vizinho. No começo ou no fim da lista,
     * nada muda.
     */
    public function move(Material $material, bool $up): void
    {
        DB::transaction(function () use ($material, $up) {
            $this->lock($material->subject);

            $ids = $material->subject->materials()->pluck('id')->all();
            $from = array_search($material->id, $ids, true);
            $to = $up ? $from - 1 : $from + 1;

            if (! isset($ids[$to])) {
                return;
            }

            [$ids[$from], $ids[$to]] = [$ids[$to], $ids[$from]];

            foreach ($ids as $index => $id) {
                Material::whereKey($id)->update(['position' => $index + 1]);
            }
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function fill(Material $material, array $data): void
    {
        $material->fill($data);

        if (($data['file'] ?? null) instanceof UploadedFile) {
            $path = $data['file']->store('materials', MaterialFiles::DISK);
            throw_if($path === false, RuntimeException::class, 'Não foi possível gravar o arquivo do material.');

            // O arquivo anterior continua no disco: nada é apagado sem autorização (RN-06).
            $material->file_path = $path;
            $material->file_name = $this->cleanName($data['file']);
            $material->file_size = $data['file']->getSize();
        }
    }

    /**
     * Nome mostrado no download, sem caracteres de controle e dentro da coluna.
     */
    private function cleanName(UploadedFile $file): string
    {
        $name = preg_replace('/[[:cntrl:]\/\\\\]/u', '', $file->getClientOriginalName()) ?? '';
        $extension = Str::lower($file->getClientOriginalExtension());
        $base = Str::substr(Str::beforeLast($name, '.'), 0, 200);

        return ($base === '' ? 'material' : $base).'.'.$extension;
    }

    /**
     * Evita que duas alterações simultâneas repitam uma posição.
     */
    private function lock(Subject $subject): void
    {
        Subject::whereKey($subject->id)->lockForUpdate()->first();
    }
}
