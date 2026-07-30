<?php

declare(strict_types=1);

namespace Modules\Verification\Policies;

use App\Models\User;
use Modules\Verification\Models\IdentityVerification;

final class IdentityVerificationPolicy
{
    public function view(User $user, IdentityVerification $verification): bool
    {
        return $user->id === $verification->user_id || $user->can('verifications.manage');
    }

    public function submit(User $user, IdentityVerification $verification): bool
    {
        return $user->id === $verification->user_id;
    }

    public function review(User $user, IdentityVerification $verification): bool
    {
        return $user->can('verifications.manage');
    }
}
