<?php

declare(strict_types=1);

namespace Modules\Startups\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Startups\Enums\StartupStatus;

final class ReviewStartupProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('review', $this->route('startupProject')) === true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in([
                StartupStatus::CHANGES_REQUESTED->value,
                StartupStatus::APPROVED->value,
                StartupStatus::REJECTED->value,
            ])],
            'review_notes' => ['nullable', 'string', 'max:10000'],
            'changes_requested' => [
                Rule::requiredIf($this->input('status') === StartupStatus::CHANGES_REQUESTED->value),
                'nullable', 'string', 'max:10000',
            ],
        ];
    }
}
