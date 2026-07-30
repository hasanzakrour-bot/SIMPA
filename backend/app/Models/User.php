<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\AccountStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Modules\Profiles\Models\InvestorProfile;
use Modules\Profiles\Models\StartupOwnerProfile;
use Modules\Profiles\Models\UserProfile;
use Modules\StartupDocuments\Models\StartupDocument;
use Modules\StartupTeams\Models\StartupTeamInvitation;
use Modules\StartupTeams\Models\StartupTeamMember;
use Modules\Startups\Models\StartupProject;
use Modules\Verification\Models\IdentityVerification;
use Modules\Verification\Models\VerificationDocument;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, HasRoles, Notifiable;

    protected $fillable = ['name','email','password','status'];
    protected $hidden = ['password','remember_token'];
    protected $casts = ['email_verified_at'=>'datetime','password'=>'hashed','status'=>AccountStatus::class];

    public function profile(): HasOne { return $this->hasOne(UserProfile::class); }
    public function startupOwnerProfile(): HasOne { return $this->hasOne(StartupOwnerProfile::class); }
    public function investorProfile(): HasOne { return $this->hasOne(InvestorProfile::class); }
    public function identityVerifications(): HasMany { return $this->hasMany(IdentityVerification::class); }
    public function verificationDocuments(): HasMany { return $this->hasMany(VerificationDocument::class); }
    public function startupProjects(): HasMany { return $this->hasMany(StartupProject::class, 'owner_user_id'); }
    public function uploadedStartupDocuments(): HasMany { return $this->hasMany(StartupDocument::class, 'uploader_user_id'); }
    public function startupTeamMemberships(): HasMany { return $this->hasMany(StartupTeamMember::class); }
    public function sentStartupTeamInvitations(): HasMany { return $this->hasMany(StartupTeamInvitation::class, 'invited_by'); }
}
