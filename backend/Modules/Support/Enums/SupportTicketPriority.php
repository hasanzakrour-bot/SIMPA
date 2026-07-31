<?php

declare(strict_types=1);

namespace Modules\Support\Enums;

enum SupportTicketPriority: string
{
    case LOW = 'low';
    case NORMAL = 'normal';
    case HIGH = 'high';
    case URGENT = 'urgent';
}
