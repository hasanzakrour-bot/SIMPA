<?php

declare(strict_types=1);

namespace Modules\Profiles\Policies;

use App\Models\User;
use Modules\Profiles\Models\UserProfile;

final class UserProfilePolicy
{
    public function view(User $user, UserProfile $profile): bool
    {
        return $user->id === $profile->user_id || $user->can('users.manage');
    }

    public function update(User $user, UserProfile $profile): bool
    {
        return $user->id === $profile->user_id;
    }
}
