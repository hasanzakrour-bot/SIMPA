<?php

declare(strict_types=1);

namespace Modules\StartupTeams\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\StartupTeams\Enums\TeamMemberPermission;
use Modules\StartupTeams\Enums\TeamMemberStatus;
use Modules\Startups\Models\StartupProject;

final class StartupTeamMember extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'startup_project_id', 'user_id', 'invited_by', 'full_name', 'email', 'phone',
        'job_title', 'project_role', 'experience_years', 'experience_summary', 'skills',
        'linkedin_url', 'ownership_percentage', 'is_full_time', 'joined_at', 'bio',
        'status', 'permissions', 'accepted_at',
    ];

    protected $casts = [
        'status' => TeamMemberStatus::class,
        'skills' => 'array',
        'permissions' => 'array',
        'ownership_percentage' => 'decimal:2',
        'is_full_time' => 'boolean',
        'joined_at' => 'date',
        'accepted_at' => 'datetime',
    ];

    public function project(): BelongsTo { return $this->belongsTo(StartupProject::class, 'startup_project_id'); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function inviter(): BelongsTo { return $this->belongsTo(User::class, 'invited_by'); }
    public function invitations(): HasMany { return $this->hasMany(StartupTeamInvitation::class); }

    public function hasPermission(TeamMemberPermission|string $permission): bool
    {
        $value = $permission instanceof TeamMemberPermission ? $permission->value : $permission;
        return in_array($value, $this->permissions ?? [], true);
    }
}
