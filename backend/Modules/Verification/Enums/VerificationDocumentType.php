<?php

declare(strict_types=1);

namespace Modules\Verification\Enums;

enum VerificationDocumentType: string
{
    case NATIONAL_ID_FRONT = 'national_id_front';
    case NATIONAL_ID_BACK = 'national_id_back';
    case PASSPORT = 'passport';
    case PROOF_OF_ADDRESS = 'proof_of_address';
    case COMMERCIAL_REGISTRATION = 'commercial_registration';
    case AUTHORIZATION_LETTER = 'authorization_letter';
    case INVESTMENT_CAPACITY_PROOF = 'investment_capacity_proof';
    case OTHER = 'other';
}
