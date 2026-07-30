<?php

declare(strict_types=1);

namespace Modules\DataRooms\Enums;

enum DataRoomFileActivityType: string
{
    case VIEWED = 'viewed';
    case DOWNLOADED = 'downloaded';
    case UPLOADED = 'uploaded';
    case DELETED = 'deleted';
}
