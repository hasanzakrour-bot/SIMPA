<?php

declare(strict_types=1);

namespace Modules\InvestmentPreferences\Controllers;

use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Modules\InvestmentPreferences\Enums\ExitStrategy;
use Modules\InvestmentPreferences\Enums\FundingInstrument;
use Modules\InvestmentPreferences\Enums\InvestmentFrequency;
use Modules\InvestmentPreferences\Enums\RiskLevel;
use Modules\InvestmentPreferences\Models\InvestorPreference;
use Modules\Startups\Enums\StartupStage;

final class InvestorPreferenceOptionController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $this->authorize('viewAny', InvestorPreference::class);

        $map = static fn (array $cases): array => array_map(static fn ($case): array => [
            'value' => $case->value,
            'label_ar' => method_exists($case, 'labelAr') ? $case->labelAr() : str_replace('_', ' ', $case->value),
            'label_en' => method_exists($case, 'labelEn') ? $case->labelEn() : ucwords(str_replace('_', ' ', $case->value)),
        ], $cases);

        return ApiResponse::success([
            'investment_frequencies' => $map(InvestmentFrequency::cases()),
            'risk_levels' => $map(RiskLevel::cases()),
            'exit_strategies' => $map(ExitStrategy::cases()),
            'funding_types' => $map(FundingInstrument::cases()),
            'startup_stages' => $map(StartupStage::cases()),
        ], 'تم جلب خيارات تفضيلات الاستثمار.');
    }
}
