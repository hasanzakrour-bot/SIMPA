<?php

declare(strict_types=1);

namespace Modules\Complaints\Enums;

enum ComplaintType: string
{
    case USER = 'user';
    case STARTUP = 'startup';
    case MESSAGE = 'message';
    case DOCUMENT = 'document';
    case OTHER = 'other';
}
