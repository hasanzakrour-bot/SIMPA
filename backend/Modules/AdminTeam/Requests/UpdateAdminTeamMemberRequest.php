<?php

declare(strict_types=1);

namespace Modules\AdminTeam\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class UpdateAdminTeamMemberRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->can('admin-team.manage') === true; }
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'min:2', 'max:120'],
            'role' => ['sometimes', Rule::in(['reviewer', 'support_agent', 'platform_analyst'])],
            'status' => ['sometimes', Rule::in(['active', 'suspended', 'deactivated'])],
            'permissions' => ['sometimes', 'array', 'max:100'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ];
    }
}
