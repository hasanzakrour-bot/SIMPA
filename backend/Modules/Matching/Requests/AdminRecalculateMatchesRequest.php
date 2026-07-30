<?php

declare(strict_types=1);

namespace Modules\Matching\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class AdminRecalculateMatchesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('matches.recalculate') === true
            && $this->user()?->hasAnyRole(['super_admin', 'reviewer']) === true;
    }

    public function rules(): array
    {
        return [
            'scope' => ['required', Rule::in(['all', 'project', 'investor'])],
            'startup_project_id' => ['required_if:scope,project', 'nullable', 'integer', 'exists:startup_projects,id'],
            'investor_user_id' => ['required_if:scope,investor', 'nullable', 'integer', 'exists:users,id'],
        ];
    }
}
