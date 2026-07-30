<?php

declare(strict_types=1);

namespace Modules\DataRooms\Enums;

enum DataRoomAccessStatus: string
{
    case PENDING = 'pending';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';
    case REVOKED = 'revoked';
    case EXPIRED = 'expired';
}
