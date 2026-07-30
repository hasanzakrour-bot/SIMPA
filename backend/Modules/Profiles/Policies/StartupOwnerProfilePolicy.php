<?php

declare(strict_types=1);

namespace Modules\Profiles\Policies;

use App\Enums\UserRole;
use App\Models\User;
use Modules\Profiles\Models\StartupOwnerProfile;

final class StartupOwnerProfilePolicy
{
    public function view(User $user, StartupOwnerProfile $profile): bool
    {
        return $user->id === $profile->user_id || $user->can('users.manage');
    }

    public function update(User $user, StartupOwnerProfile $profile): bool
    {
        return $user->id === $profile->user_id
            && $user->hasRole(UserRole::STARTUP_OWNER->value);
    }
}
