<?php

declare(strict_types=1);

namespace Modules\Verification\Policies;

use App\Models\User;
use Modules\Verification\Models\VerificationDocument;

final class VerificationDocumentPolicy
{
    public function view(User $user, VerificationDocument $document): bool
    {
        return $user->id === $document->user_id || $user->can('verifications.manage');
    }

    public function delete(User $user, VerificationDocument $document): bool
    {
        return $user->id === $document->user_id
            && in_array($document->verification->status->value, ['not_submitted', 'changes_requested'], true);
    }
}
