<?php

declare(strict_types=1);

namespace Modules\Deals\Enums;

enum DealPaymentStatus: string
{
    case PENDING = 'pending';
    case CONFIRMED = 'confirmed';
    case FAILED = 'failed';
    case REFUNDED = 'refunded';
}
