<?php

declare(strict_types=1);

namespace Modules\StartupTeams\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Startups\Models\StartupProject;

final class StartupTeamInvitation extends Model
{
    protected $fillable = [
        'startup_project_id', 'startup_team_member_id', 'invited_by', 'email',
        'token_hash', 'expires_at', 'accepted_at', 'revoked_at',
    ];

    protected $hidden = ['token_hash'];

    protected $casts = [
        'expires_at' => 'datetime',
        'accepted_at' => 'datetime',
        'revoked_at' => 'datetime',
    ];

    public function project(): BelongsTo { return $this->belongsTo(StartupProject::class, 'startup_project_id'); }
    public function member(): BelongsTo { return $this->belongsTo(StartupTeamMember::class, 'startup_team_member_id'); }
    public function inviter(): BelongsTo { return $this->belongsTo(User::class, 'invited_by'); }

    public function isUsable(): bool
    {
        return $this->accepted_at === null && $this->revoked_at === null && $this->expires_at->isFuture();
    }
}
