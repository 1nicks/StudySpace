<?php

namespace App\Http\Requests\Admin;

use App\Models\Course;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        $course = $this->route('course');

        return $course instanceof Course
            ? $this->user()->can('update', $course)
            : $this->user()->can('create', Course::class);
    }

    /**
     * @return array<string, array<int, ValidationRule|string|object>>
     */
    public function rules(): array
    {
        $course = $this->route('course');

        return [
            'name' => ['required', 'string', 'max:150', Rule::unique(Course::class)->ignore($course)],
            'acronym' => ['nullable', 'string', 'max:20', Rule::unique(Course::class)->ignore($course)],
        ];
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('acronym'))) {
            $this->merge(['acronym' => Str::upper($this->input('acronym'))]);
        }
    }
}
