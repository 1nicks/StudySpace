<?php

namespace App\Http\Requests;

use App\Enums\EnrollmentStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EnrollmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('track', $this->route('subject'));
    }

    /**
     * @return array<string, array<int, ValidationRule|string|object>>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(EnrollmentStatus::class)],
        ];
    }

    public function status(): EnrollmentStatus
    {
        return EnrollmentStatus::from($this->validated('status'));
    }
}
