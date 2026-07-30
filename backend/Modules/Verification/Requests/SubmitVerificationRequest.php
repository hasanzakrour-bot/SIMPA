<?php

declare(strict_types=1);

namespace Modules\Verification\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class SubmitVerificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'metadata' => ['nullable', 'array'],
            'metadata.legal_name' => ['sometimes', 'nullable', 'string', 'max:190'],
            'metadata.registration_number' => ['sometimes', 'nullable', 'string', 'max:100'],
            'metadata.notes' => ['sometimes', 'nullable', 'string', 'max:2000'],
        ];
    }
}
