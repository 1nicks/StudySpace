<?php

namespace App\Http\Requests\Admin;

use App\Enums\MaterialType;
use App\Models\Material;
use App\Support\MaterialFiles;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MaterialRequest extends FormRequest
{
    public function authorize(): bool
    {
        $material = $this->route('material');

        return $material instanceof Material
            ? $this->user()->can('update', $material)
            : $this->user()->can('create', Material::class);
    }

    /**
     * Só os campos do tipo escolhido são validados e aproveitados.
     *
     * @return array<string, array<int, ValidationRule|string|object>>
     */
    public function rules(): array
    {
        $material = $this->route('material');

        return [
            ...($material ? [] : ['type' => ['required', 'string', Rule::enum(MaterialType::class)]]),
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:500'],
            ...match ($material->type ?? $this->chosenType()) {
                MaterialType::Link => ['url' => ['required', 'string', 'max:2048', 'url:http,https']],
                MaterialType::File => ['file' => [
                    $material ? 'nullable' : 'required',
                    'file',
                    'extensions:'.implode(',', MaterialFiles::EXTENSIONS),
                    'mimetypes:'.implode(',', MaterialFiles::MIME_TYPES),
                    'max:'.MaterialFiles::maxKilobytes(),
                ]],
                MaterialType::Text => ['content' => ['required', 'string', 'max:20000']],
                null => [],
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $tooLarge = 'O arquivo passa do limite de '.MaterialFiles::formatSize(MaterialFiles::maxBytes()).'.';
        $wrongFormat = 'O formato deste arquivo não é aceito. Use um destes: '.implode(', ', MaterialFiles::EXTENSIONS).'.';

        return [
            'type.required' => 'Escolha o tipo do material.',
            'url.url' => 'Informe o endereço completo, começando com http:// ou https://.',
            'file.required' => 'Escolha um arquivo.',
            'file.max' => $tooLarge,
            'file.uploaded' => $tooLarge,
            'file.extensions' => $wrongFormat,
            'file.mimetypes' => $wrongFormat,
        ];
    }

    protected function prepareForValidation(): void
    {
        // O navegador envia quebras de linha com dois caracteres, e o limite conta um.
        if (is_string($this->input('content'))) {
            $this->merge(['content' => str_replace("\r\n", "\n", $this->input('content'))]);
        }
    }

    private function chosenType(): ?MaterialType
    {
        $type = $this->input('type');

        return is_string($type) ? MaterialType::tryFrom($type) : null;
    }
}
