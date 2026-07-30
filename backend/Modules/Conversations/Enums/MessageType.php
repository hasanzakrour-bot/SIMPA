<?php

declare(strict_types=1);

namespace Modules\Conversations\Enums;

enum MessageType: string
{
    case TEXT = 'text';
    case FILE = 'file';
    case SYSTEM = 'system';
}
