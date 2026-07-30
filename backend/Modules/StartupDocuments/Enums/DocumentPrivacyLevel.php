<?php

declare(strict_types=1);

namespace Modules\StartupDocuments\Enums;

enum DocumentPrivacyLevel: string
{
    case PUBLIC = 'public';
    case MATCHED_INVESTORS = 'matched_investors';
    case ACCESS_APPROVAL_REQUIRED = 'access_approval_required';
    case NDA_REQUIRED = 'nda_required';
    case PRIVATE = 'private';
}
