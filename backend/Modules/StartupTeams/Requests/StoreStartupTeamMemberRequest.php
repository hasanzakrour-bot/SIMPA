<?php

declare(strict_types=1);

namespace Modules\StartupTeams\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\StartupTeams\Enums\TeamMemberPermission;

final class StoreStartupTeamMemberRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return [
            'full_name'=>['required','string','max:180'],
            'email'=>['required','email:rfc','max:190'],
            'phone'=>['nullable','string','max:40'],
            'job_title'=>['required','string','max:160'],
            'project_role'=>['required','string','max:160'],
            'experience_years'=>['nullable','integer','min:0','max:80'],
            'experience_summary'=>['nullable','string','max:5000'],
            'skills'=>['nullable','array','max:30'],
            'skills.*'=>['string','max:100'],
            'linkedin_url'=>['nullable','url','max:255'],
            'ownership_percentage'=>['nullable','numeric','min:0','max:100'],
            'is_full_time'=>['required','boolean'],
            'joined_at'=>['nullable','date'],
            'bio'=>['nullable','string','max:5000'],
            'permissions'=>['required','array','min:1','max:10'],
            'permissions.*'=>['string','distinct',Rule::enum(TeamMemberPermission::class)],
        ];
    }
}
