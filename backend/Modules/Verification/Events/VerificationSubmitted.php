<?php

declare(strict_types=1);

namespace Modules\Verification\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Modules\Verification\Models\IdentityVerification;

final class VerificationSubmitted
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(public readonly IdentityVerification $verification)
    {
    }
}
