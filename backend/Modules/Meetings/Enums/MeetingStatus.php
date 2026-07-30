<?php

declare(strict_types=1);

namespace Modules\Meetings\Enums;

enum MeetingStatus: string
{
    case PROPOSED = 'proposed';
    case SCHEDULED = 'scheduled';
    case REJECTED = 'rejected';
    case CANCELLED = 'cancelled';
    case COMPLETED = 'completed';
    case RESCHEDULED = 'rescheduled';
}
