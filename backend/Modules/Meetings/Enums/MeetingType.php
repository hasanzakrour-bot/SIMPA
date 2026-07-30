<?php

declare(strict_types=1);

namespace Modules\Meetings\Enums;

enum MeetingType: string
{
    case ONLINE = 'online';
    case IN_PERSON = 'in_person';
    case PHONE = 'phone';
}
