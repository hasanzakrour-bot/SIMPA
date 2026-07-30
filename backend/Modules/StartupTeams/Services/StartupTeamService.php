<?php

declare(strict_types=1);

namespace Modules\StartupTeams\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Modules\AuditLogs\Services\AuditLogger;
use Modules\StartupTeams\Enums\TeamMemberStatus;
use Modules\StartupTeams\Models\StartupTeamInvitation;
use Modules\StartupTeams\Models\StartupTeamMember;
use Modules\StartupTeams\Notifications\StartupTeamInvitationNotification;
use Modules\Startups\Models\StartupProject;

final class StartupTeamService
{
    public function __construct(private readonly AuditLogger $auditLogger) {}

    public function invite(User $actor, StartupProject $project, array $data): StartupTeamMember
    {
        $email = Str::lower(trim($data['email']));
        if (Str::lower($project->owner->email) === $email) {
            throw ValidationException::withMessages(['email' => ['مالك المشروع عضو تلقائي ولا يحتاج إلى دعوة.']]);
        }

        [$member, $token] = DB::transaction(function () use ($actor, $project, $data, $email): array {
            $existing = StartupTeamMember::withTrashed()
                ->where('startup_project_id', $project->id)
                ->where('email', $email)
                ->first();

            if ($existing?->status === TeamMemberStatus::ACTIVE && $existing->deleted_at === null) {
                throw ValidationException::withMessages(['email' => ['هذا المستخدم عضو نشط بالفعل.']]);
            }

            $payload = array_merge($data, [
                'startup_project_id' => $project->id,
                'email' => $email,
                'invited_by' => $actor->id,
                'status' => TeamMemberStatus::INVITED,
                'accepted_at' => null,
            ]);

            if ($existing) {
                $existing->restore();
                $existing->update($payload);
                $member = $existing->fresh();
            } else {
                $member = StartupTeamMember::query()->create($payload);
            }

            StartupTeamInvitation::query()
                ->where('startup_team_member_id', $member->id)
                ->whereNull('accepted_at')
                ->whereNull('revoked_at')
                ->update(['revoked_at' => now()]);

            $token = Str::random(64);
            StartupTeamInvitation::query()->create([
                'startup_project_id' => $project->id,
                'startup_team_member_id' => $member->id,
                'invited_by' => $actor->id,
                'email' => $email,
                'token_hash' => hash('sha256', $token),
                'expires_at' => now()->addDays(7),
            ]);

            $this->auditLogger->log($actor, 'startup.team.invited', $member, null, $member->toArray());
            return [$member, $token];
        });

        Notification::route('mail', $email)->notify(new StartupTeamInvitationNotification(
            $project->name_ar,
            $actor->name,
            $token,
        ));

        return $member->load(['project', 'user']);
    }

    public function update(User $actor, StartupTeamMember $member, array $data): StartupTeamMember
    {
        $before = $member->toArray();
        $member->update($data);
        $this->auditLogger->log($actor, 'startup.team.updated', $member, $before, $member->fresh()->toArray());
        return $member->fresh()->load(['project', 'user']);
    }

    public function remove(User $actor, StartupTeamMember $member): void
    {
        DB::transaction(function () use ($actor, $member): void {
            StartupTeamInvitation::query()
                ->where('startup_team_member_id', $member->id)
                ->whereNull('accepted_at')
                ->whereNull('revoked_at')
                ->update(['revoked_at' => now()]);
            $before = $member->toArray();
            $member->update(['status' => TeamMemberStatus::REVOKED]);
            $member->delete();
            $this->auditLogger->log($actor, 'startup.team.removed', $member, $before, null);
        });
    }

    public function resend(User $actor, StartupTeamMember $member): StartupTeamMember
    {
        if ($member->status === TeamMemberStatus::ACTIVE) {
            throw ValidationException::withMessages(['member' => ['لا يمكن إعادة إرسال دعوة لعضو نشط.']]);
        }

        return $this->invite($actor, $member->project, [
            'full_name' => $member->full_name,
            'email' => $member->email,
            'phone' => $member->phone,
            'job_title' => $member->job_title,
            'project_role' => $member->project_role,
            'experience_years' => $member->experience_years,
            'experience_summary' => $member->experience_summary,
            'skills' => $member->skills,
            'linkedin_url' => $member->linkedin_url,
            'ownership_percentage' => $member->ownership_percentage,
            'is_full_time' => $member->is_full_time,
            'joined_at' => $member->joined_at?->toDateString(),
            'bio' => $member->bio,
            'permissions' => $member->permissions,
        ]);
    }

    public function accept(User $user, string $plainToken): StartupTeamMember
    {
        return DB::transaction(function () use ($user, $plainToken): StartupTeamMember {
            $invitation = StartupTeamInvitation::query()
                ->with(['member.project.owner'])
                ->where('token_hash', hash('sha256', $plainToken))
                ->lockForUpdate()
                ->firstOrFail();

            if (! $invitation->isUsable()) {
                throw ValidationException::withMessages(['invitation' => ['الدعوة غير صالحة أو منتهية.']]);
            }
            if (Str::lower($user->email) !== Str::lower($invitation->email)) {
                throw ValidationException::withMessages(['email' => ['يجب تسجيل الدخول بالبريد الذي استلم الدعوة.']]);
            }
            if ($invitation->project->owner_user_id === $user->id) {
                throw ValidationException::withMessages(['invitation' => ['مالك المشروع لا يقبل دعوة فريق.']]);
            }

            $invitation->update(['accepted_at' => now()]);
            $invitation->member->update([
                'user_id' => $user->id,
                'status' => TeamMemberStatus::ACTIVE,
                'accepted_at' => now(),
            ]);
            $member = $invitation->member->fresh()->load(['project', 'user']);
            $this->auditLogger->log($user, 'startup.team.invitation.accepted', $member, null, $member->toArray());
            return $member;
        });
    }
}
