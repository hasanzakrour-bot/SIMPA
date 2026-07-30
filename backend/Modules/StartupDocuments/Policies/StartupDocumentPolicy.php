<?php

declare(strict_types=1);

namespace Modules\StartupDocuments\Policies;

use App\Models\User;
use Modules\StartupDocuments\Enums\DocumentPrivacyLevel;
use Modules\StartupDocuments\Models\StartupDocument;
use Modules\Startups\Enums\StartupStatus;

final class StartupDocumentPolicy
{
    public function view(User $user, StartupDocument $document): bool
    {
        return $document->project->owner_user_id === $user->id
            || $user->can('startups.review')
            || (
                $document->project->status === StartupStatus::PUBLISHED
                && $document->privacy_level === DocumentPrivacyLevel::PUBLIC
            );
    }

    public function download(User $user, StartupDocument $document): bool
    {
        return $document->is_downloadable && $this->view($user, $document);
    }

    public function delete(User $user, StartupDocument $document): bool
    {
        return $document->project->owner_user_id === $user->id
            && $document->project->status->isEditableByOwner();
    }
}
