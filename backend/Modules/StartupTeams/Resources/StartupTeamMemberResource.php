<?php

declare(strict_types=1);

namespace Modules\StartupTeams\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class StartupTeamMemberResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $user = $request->user();
        $canSeePrivate = $user !== null && (
            $user->id === $this->user_id
            || $user->id === $this->project?->owner_user_id
            || $user->can('startups.review')
        );

        return [
            'id'=>$this->id,
            'full_name'=>$this->full_name,
            'email'=>$this->when($canSeePrivate, $this->email),
            'phone'=>$this->when($canSeePrivate, $this->phone),
            'job_title'=>$this->job_title,
            'project_role'=>$this->project_role,
            'experience_years'=>$this->experience_years,
            'experience_summary'=>$this->experience_summary,
            'skills'=>$this->skills ?? [],
            'linkedin_url'=>$this->linkedin_url,
            'ownership_percentage'=>$this->when($canSeePrivate, (float) $this->ownership_percentage),
            'is_full_time'=>$this->is_full_time,
            'joined_at'=>$this->joined_at?->toDateString(),
            'bio'=>$this->bio,
            'status'=>$this->status->value,
            'permissions'=>$this->when($canSeePrivate, $this->permissions ?? []),
            'accepted_at'=>$this->accepted_at?->toISOString(),
        ];
    }
}
