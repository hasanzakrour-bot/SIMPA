<?php

declare(strict_types=1);

namespace Modules\StartupTeams\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\StartupTeams\Enums\TeamMemberPermission;

final class UpdateStartupTeamMemberRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return [
            'full_name'=>['sometimes','required','string','max:180'],
            'phone'=>['sometimes','nullable','string','max:40'],
            'job_title'=>['sometimes','required','string','max:160'],
            'project_role'=>['sometimes','required','string','max:160'],
            'experience_years'=>['sometimes','nullable','integer','min:0','max:80'],
            'experience_summary'=>['sometimes','nullable','string','max:5000'],
            'skills'=>['sometimes','nullable','array','max:30'],
            'skills.*'=>['string','max:100'],
            'linkedin_url'=>['sometimes','nullable','url','max:255'],
            'ownership_percentage'=>['sometimes','numeric','min:0','max:100'],
            'is_full_time'=>['sometimes','boolean'],
            'joined_at'=>['sometimes','nullable','date'],
            'bio'=>['sometimes','nullable','string','max:5000'],
            'permissions'=>['sometimes','array','min:1','max:10'],
            'permissions.*'=>['string','distinct',Rule::enum(TeamMemberPermission::class)],
        ];
    }
}
