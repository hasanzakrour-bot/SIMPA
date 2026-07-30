<?php

declare(strict_types=1);

namespace Modules\Matching\Policies;

use App\Models\User;
use Modules\Matching\Models\MatchSetting;

final class MatchSettingPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('matches.manage-settings');
    }

    public function update(User $user, MatchSetting $setting): bool
    {
        return $user->can('matches.manage-settings');
    }
}
