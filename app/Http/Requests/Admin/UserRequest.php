<?php

namespace App\Http\Requests\Admin;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        $target = $this->route('user');

        return $target instanceof User
            ? $this->user()->can('update', $target)
            : $this->user()->can('create', User::class);
    }

    /**
     * @return array<string, array<int, ValidationRule|string|object>>
     */
    public function rules(): array
    {
        $target = $this->route('user');

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)->ignore($target)],
            'role' => ['required', Rule::enum(UserRole::class)],
            'course_id' => [
                Rule::excludeIf($this->input('role') !== UserRole::Student->value),
                'required',
                'integer',
                // Aceita cursos ativos ou o curso que o usuário já tem.
                Rule::exists('courses', 'id')->where(
                    fn ($query) => $query->where(
                        fn ($query) => $query->where('is_active', true)->orWhere('id', $target?->course_id)
                    )
                ),
            ],
        ];

        if (! $target) {
            $rules['password'] = ['required', 'string', 'confirmed', Password::defaults()];
        } elseif ($this->user()->cannot('changeRole', $target)) {
            $rules['role'][] = Rule::in([$target->role->value]);
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'role.in' => 'Você não pode alterar o próprio perfil.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            $this->merge(['email' => Str::lower($this->input('email'))]);
        }
    }
}
