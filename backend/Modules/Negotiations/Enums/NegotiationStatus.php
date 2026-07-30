<?php

declare(strict_types=1);

namespace Modules\Negotiations\Enums;

enum NegotiationStatus: string
{
    case INITIATED = 'initiated';
    case UNDER_NEGOTIATION = 'under_negotiation';
    case WAITING_FOR_STARTUP = 'waiting_for_startup';
    case WAITING_FOR_INVESTOR = 'waiting_for_investor';
    case ACCEPTED = 'accepted';
    case REJECTED = 'rejected';
    case WITHDRAWN = 'withdrawn';
    case EXPIRED = 'expired';
    case CANCELLED = 'cancelled';
}
