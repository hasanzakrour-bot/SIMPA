<?php

declare(strict_types=1);

namespace Modules\Support\Enums;

enum SupportTicketCategory: string
{
    case ACCOUNT = 'account';
    case VERIFICATION = 'verification';
    case STARTUP = 'startup';
    case INVESTMENT = 'investment';
    case DEAL = 'deal';
    case TECHNICAL = 'technical';
    case SECURITY = 'security';
    case OTHER = 'other';
}
