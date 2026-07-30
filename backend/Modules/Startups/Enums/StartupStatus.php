<?php

declare(strict_types=1);

namespace Modules\Startups\Enums;

enum StartupStatus: string
{
    case DRAFT = 'draft';
    case PENDING_REVIEW = 'pending_review';
    case CHANGES_REQUESTED = 'changes_requested';
    case APPROVED = 'approved';
    case PUBLISHED = 'published';
    case TEMPORARILY_HIDDEN = 'temporarily_hidden';
    case FUNDRAISING_PAUSED = 'fundraising_paused';
    case FUNDED = 'funded';
    case REJECTED = 'rejected';
    case SUSPENDED = 'suspended';
    case ARCHIVED = 'archived';

    public function isEditableByOwner(): bool
    {
        return in_array($this, [self::DRAFT, self::CHANGES_REQUESTED], true);
    }

    public function isPubliclyVisible(): bool
    {
        return $this === self::PUBLISHED;
    }
}
