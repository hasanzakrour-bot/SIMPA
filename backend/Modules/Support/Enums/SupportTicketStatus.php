<?php

declare(strict_types=1);

namespace Modules\Support\Enums;

enum SupportTicketStatus: string
{
    case OPEN = 'open';
    case IN_PROGRESS = 'in_progress';
    case WAITING_FOR_USER = 'waiting_for_user';
    case RESOLVED = 'resolved';
    case CLOSED = 'closed';
}
