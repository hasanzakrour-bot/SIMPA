<?php

declare(strict_types=1);

namespace Modules\Matching\Observers;

use Modules\InvestmentPreferences\Models\InvestorPreference;
use Modules\Matching\Jobs\CalculateInvestorMatchesJob;

final class InvestorPreferenceObserver
{
    public bool $afterCommit = true;

    public function saved(InvestorPreference $preference): void
    {
        if ($preference->user_id !== null) {
            CalculateInvestorMatchesJob::dispatch((int) $preference->user_id);
        }
    }
}
