<?php

declare(strict_types=1);

namespace Modules\InvestmentPreferences\Services;

use Modules\InvestmentPreferences\Models\InvestorPreference;

final class InvestorPreferenceCompletionCalculator
{
    public function calculate(InvestorPreference $preference): int
    {
        $hasPreferredCategories = $preference->relationLoaded('preferredCategories')
            ? $preference->preferredCategories->isNotEmpty()
            : $preference->preferredCategories()->exists();
        $hasPreferredStages = $preference->relationLoaded('preferredStages')
            ? $preference->preferredStages->isNotEmpty()
            : $preference->preferredStages()->exists();
        $hasPreferredFundingTypes = $preference->relationLoaded('preferredFundingTypes')
            ? $preference->preferredFundingTypes->isNotEmpty()
            : $preference->preferredFundingTypes()->exists();
        $hasPreferredLocations = $preference->relationLoaded('preferredLocations')
            ? $preference->preferredLocations->isNotEmpty()
            : $preference->preferredLocations()->exists();

        $checks = [
            $preference->available_amount !== null,
            $preference->min_investment_per_project !== null,
            $preference->max_investment_per_project !== null,
            $preference->investment_frequency !== null,
            $preference->risk_level !== null,
            $preference->min_ownership_percentage !== null,
            $preference->max_ownership_percentage !== null,
            $hasPreferredCategories,
            $hasPreferredStages,
            $hasPreferredFundingTypes,
            $hasPreferredLocations || $preference->accepts_international_projects,
            $preference->exit_strategy !== null,
        ];

        return (int) round((count(array_filter($checks)) / count($checks)) * 100);
    }
}
