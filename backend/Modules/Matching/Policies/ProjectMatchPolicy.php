<?php

declare(strict_types=1);

namespace Modules\Matching\Policies;

use App\Models\User;
use Modules\Matching\Models\ProjectMatch;

final class ProjectMatchPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('matches.view');
    }

    public function view(User $user, ProjectMatch $match): bool
    {
        if (! $user->can('matches.view')) {
            return false;
        }

        if ($user->hasAnyRole(['super_admin', 'reviewer'])) {
            return true;
        }

        if ((int) $match->investor_user_id === (int) $user->id) {
            return true;
        }

        return (int) $match->project()->value('owner_user_id') === (int) $user->id;
    }
}
