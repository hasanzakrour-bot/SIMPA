<?php

declare(strict_types=1);

namespace Modules\Matching\Jobs;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Modules\Matching\Services\MatchCalculationService;

final class CalculateInvestorMatchesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 300;

    public function __construct(public readonly int $investorUserId)
    {
    }

    public function handle(MatchCalculationService $service): void
    {
        $investor = User::query()->findOrFail($this->investorUserId);
        $service->calculateForInvestor($investor);
    }
}
