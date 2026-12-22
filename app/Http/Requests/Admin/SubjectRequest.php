<?php

namespace App\Http\Requests\Admin;

use App\Models\Subject;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SubjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        $subject = $this->route('subject');

        return $subject instanceof Subject
            ? $this->user()->can('update', $subject)
            : $this->user()->can('create', Subject::class);
    }

    /**
     * @return array<string, array<int, ValidationRule|string|object>>
     */
    public function rules(): array
    {
        $subject = $this->route('subject');

        // Nome e código são únicos dentro do curso, nunca entre cursos diferentes.
        $uniqueInCourse = fn (string $column) => Rule::unique('subjects', $column)
            ->where('course_id', $this->integer('course_id'))
            ->ignore($subject);

        return [
            'course_id' => [
                'required',
                'integer',
                // Aceita cursos ativos ou o curso que a disciplina já tem.
                Rule::exists('courses', 'id')->where(
                    fn ($query) => $query->where(
                        fn ($query) => $query->where('is_active', true)->orWhere('id', $subject?->course_id)
                    )
                ),
            ],
            'name' => ['required', 'string', 'max:150', $uniqueInCourse('name')],
            'code' => ['nullable', 'string', 'max:30', $uniqueInCourse('code')],
            'term' => ['nullable', 'integer', 'between:1,20'],
            'workload_hours' => ['nullable', 'integer', 'between:1,2000'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('code'))) {
            $this->merge(['code' => Str::upper($this->input('code'))]);
        }
    }
}
