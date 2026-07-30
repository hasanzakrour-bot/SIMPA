<?php

declare(strict_types=1);

namespace Modules\Verification\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Verification\Enums\VerificationStatus;

final class ReviewVerificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('verifications.manage') === true;
    }

    public function rules(): array
    {
        return [
            'status' => [
                'required',
                Rule::in([
                    VerificationStatus::VERIFIED->value,
                    VerificationStatus::REJECTED->value,
                    VerificationStatus::CHANGES_REQUESTED->value,
                ]),
            ],
            'requested_changes' => [
                'nullable', 'string', 'max:3000',
                'required_if:status,' . VerificationStatus::CHANGES_REQUESTED->value,
            ],
            'rejection_reason' => [
                'nullable', 'string', 'max:3000',
                'required_if:status,' . VerificationStatus::REJECTED->value,
            ],
            'expires_at' => ['nullable', 'date', 'after:today'],
        ];
    }
}
