<?php

declare(strict_types=1);

namespace Modules\InvestmentOffers\Enums;

enum OfferStatus: string
{
    case DRAFT = 'draft';
    case SUBMITTED = 'submitted';
    case UNDER_NEGOTIATION = 'under_negotiation';
    case ACCEPTED = 'accepted';
    case REJECTED = 'rejected';
    case WITHDRAWN = 'withdrawn';
    case EXPIRED = 'expired';
}
