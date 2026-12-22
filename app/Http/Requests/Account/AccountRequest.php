<?php

namespace App\Http\Requests\Account;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class AccountRequest extends FormRequest
{
    /**
     * Cada pessoa altera somente a própria conta: a rota não recebe outro usuário.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * O limite de 2 MB é o padrão de envio do PHP (upload_max_filesize).
     *
     * @return array<string, array<int, ValidationRule|string|object>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            // "mimes" confere o conteúdo, e "dimensions" só passa se a imagem puder ser lida.
            'photo' => ['bail', 'nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:min_width=1,min_height=1'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'photo.file' => 'Escolha uma imagem JPG, PNG ou WebP.',
            'photo.mimes' => 'Escolha uma imagem JPG, PNG ou WebP.',
            'photo.max' => 'A foto pode ter no máximo 2 MB.',
            'photo.uploaded' => 'A foto não foi enviada. Escolha uma imagem de até 2 MB.',
            'photo.dimensions' => 'Não foi possível ler esta imagem. Escolha outra foto.',
        ];
    }
}
