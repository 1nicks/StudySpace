<?php

namespace App\Http\Requests\Study;

use App\Enums\StudyItemType;
use App\Models\StudyItem;
use App\Support\MaterialFiles;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StudyItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        // authorize() mantém a resposta 404 da Policy para quem não é dono.
        $this->item()
            ? Gate::authorize('manage', $this->item())
            : Gate::authorize('create', [StudyItem::class, $this->route('subject')]);

        return true;
    }

    /**
     * A pasta escolhida é conferida em StudyItemService, junto com a gravação.
     *
     * @return array<string, array<int, ValidationRule|string|object>>
     */
    public function rules(): array
    {
        $isNew = $this->item() === null;
        $type = $this->item()->type ?? $this->chosenType();

        return [
            ...($isNew ? ['type' => ['required', 'string', Rule::enum(StudyItemType::class)]] : []),
            // Documento novo pode ficar com o nome do arquivo.
            'name' => [$isNew && $type === StudyItemType::Document ? 'nullable' : 'required', 'string', 'max:150'],
            'parent_id' => ['nullable', 'integer'],
            ...match (true) {
                $type === StudyItemType::Note => ['content' => ['required', 'string', 'max:20000']],
                $type === StudyItemType::Document && $isNew => ['file' => MaterialFiles::rules()],
                default => [],
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'parent_id.integer' => 'Escolha uma pasta da lista.',
            ...MaterialFiles::messages(),
        ];
    }

    public function type(): StudyItemType
    {
        return StudyItemType::from($this->validated('type'));
    }

    protected function prepareForValidation(): void
    {
        // O navegador envia quebras de linha com dois caracteres, e o limite conta um.
        if (is_string($this->input('content'))) {
            $this->merge(['content' => str_replace("\r\n", "\n", $this->input('content'))]);
        }
    }

    private function item(): ?StudyItem
    {
        return $this->route('item');
    }

    private function chosenType(): ?StudyItemType
    {
        $type = $this->input('type');

        return is_string($type) ? StudyItemType::tryFrom($type) : null;
    }
}
