<?php

declare(strict_types=1);

namespace Modules\Conversations\Enums;

enum ConversationStatus: string
{
    case ACTIVE = 'active';
    case ARCHIVED = 'archived';
    case BLOCKED = 'blocked';
}
