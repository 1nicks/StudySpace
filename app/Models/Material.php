<?php

namespace App\Models;

use App\Enums\MaterialType;
use App\Support\MaterialFiles;
use Database\Factories\MaterialFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * Material padrão: publicado pelo administrador em uma disciplina.
 */
#[Fillable(['title', 'description', 'url', 'content'])]
class Material extends Model
{
    /** @use HasFactory<MaterialFactory> */
    use HasFactory;

    /**
     * Valores iniciais do modelo. Disciplina, tipo, arquivo, ordem e situação
     * ficam fora de Fillable para que só mudem de forma explícita no código.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'is_active' => true,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => MaterialType::class,
            'file_size' => 'integer',
            'position' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Subject, $this>
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * @param  Builder<Material>  $query
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /**
     * O que a pessoa precisa saber antes de abrir: o site do link, ou o formato
     * e o tamanho do arquivo.
     */
    public function summary(): ?string
    {
        return match ($this->type) {
            MaterialType::Link => Str::chopStart((string) parse_url($this->url, PHP_URL_HOST), 'www.'),
            MaterialType::File => Str::upper(pathinfo($this->file_name, PATHINFO_EXTENSION)).', '.MaterialFiles::formatSize($this->file_size),
            MaterialType::Text => null,
        };
    }
}
