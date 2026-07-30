<?php

declare(strict_types=1);

namespace Modules\Interests\Enums;

enum InterestStatus: string
{
    case PENDING = 'pending';
    case VIEWED = 'viewed';
    case ACCEPTED = 'accepted';
    case REJECTED = 'rejected';
    case WITHDRAWN = 'withdrawn';
    case EXPIRED = 'expired';
}
