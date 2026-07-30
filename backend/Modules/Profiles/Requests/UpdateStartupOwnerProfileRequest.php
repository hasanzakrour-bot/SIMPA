<?php

declare(strict_types=1);

namespace Modules\Profiles\Requests;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Profiles\Enums\WorkingCommitment;

final class UpdateStartupOwnerProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole(UserRole::STARTUP_OWNER->value) === true;
    }

    public function rules(): array
    {
        return [
            'working_commitment' => ['nullable', Rule::enum(WorkingCommitment::class)],
            'commitment_percentage' => ['nullable', 'integer', 'min:1', 'max:100'],
            'can_relocate' => ['nullable', 'boolean'],
            'skills' => ['nullable', 'array', 'max:50'],
            'skills.*' => ['string', 'max:100'],
            'previous_projects' => ['nullable', 'array', 'max:30'],
            'previous_projects.*.name' => ['required_with:previous_projects', 'string', 'max:150'],
            'previous_projects.*.description' => ['nullable', 'string', 'max:1000'],
            'previous_companies' => ['nullable', 'array', 'max:30'],
            'previous_companies.*.name' => ['required_with:previous_companies', 'string', 'max:150'],
            'previous_companies.*.role' => ['nullable', 'string', 'max:120'],
        ];
    }
}
