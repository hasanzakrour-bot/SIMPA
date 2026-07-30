<?php

declare(strict_types=1);

namespace Modules\Deals\Enums;

enum DealStatus: string
{
    case NEW = 'new';
    case MEETING_SCHEDULED = 'meeting_scheduled';
    case NDA_PENDING = 'nda_pending';
    case NDA_SIGNED = 'nda_signed';
    case DUE_DILIGENCE = 'due_diligence';
    case TERM_SHEET_NEGOTIATION = 'term_sheet_negotiation';
    case TERM_SHEET_SIGNED = 'term_sheet_signed';
    case CONTRACTS_PENDING = 'contracts_pending';
    case PAYMENT_PENDING = 'payment_pending';
    case PARTIALLY_FUNDED = 'partially_funded';
    case FUNDED = 'funded';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';
    case FAILED = 'failed';
}
