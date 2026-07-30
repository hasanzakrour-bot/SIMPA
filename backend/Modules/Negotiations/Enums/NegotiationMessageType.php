<?php

declare(strict_types=1);

namespace Modules\Negotiations\Enums;

enum NegotiationMessageType: string
{
    case MESSAGE = 'message';
    case OFFER_VERSION = 'offer_version';
    case SYSTEM = 'system';
}
