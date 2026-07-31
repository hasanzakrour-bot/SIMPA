<?php

declare(strict_types=1);

namespace Modules\AdminTeam\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StoreAdminTeamMemberRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->can('admin-team.manage') === true; }
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190', 'unique:users,email'],
            'role' => ['required', Rule::in(['reviewer', 'support_agent', 'platform_analyst'])],
            'password' => ['nullable', 'string', 'min:10', 'max:100'],
            'permissions' => ['sometimes', 'array', 'max:100'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ];
    }
}
