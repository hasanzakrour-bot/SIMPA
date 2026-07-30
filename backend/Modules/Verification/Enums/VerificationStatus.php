<?php

declare(strict_types=1);

namespace Modules\Verification\Enums;

enum VerificationStatus: string
{
    case NOT_SUBMITTED = 'not_submitted';
    case PENDING = 'pending';
    case UNDER_REVIEW = 'under_review';
    case CHANGES_REQUESTED = 'changes_requested';
    case VERIFIED = 'verified';
    case REJECTED = 'rejected';
    case EXPIRED = 'expired';
    case SUSPENDED = 'suspended';
}
