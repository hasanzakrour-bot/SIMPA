<?php

declare(strict_types=1);

namespace Modules\Deals\Enums;

enum DealDocumentType: string
{
    case NDA = 'nda';
    case TERM_SHEET = 'term_sheet';
    case FINAL_CONTRACT = 'final_contract';
    case PAYMENT_PROOF = 'payment_proof';
    case OTHER = 'other';
}
