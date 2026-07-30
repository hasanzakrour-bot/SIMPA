<?php

declare(strict_types=1);

namespace Modules\Complaints\Enums;

enum ComplaintStatus: string
{
    case OPEN = 'open';
    case UNDER_REVIEW = 'under_review';
    case RESOLVED = 'resolved';
    case REJECTED = 'rejected';
}
