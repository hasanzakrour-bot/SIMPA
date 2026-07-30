<?php

declare(strict_types=1);

namespace Tests\Unit;

use Modules\InvestmentPreferences\Models\InvestorPreference;
use Modules\InvestmentPreferences\Services\InvestorPreferenceCompletionCalculator;
use PHPUnit\Framework\TestCase;

final class InvestorPreferenceCompletionCalculatorTest extends TestCase
{
    public function test_empty_preference_has_low_completion(): void
    {
        $preference = new InvestorPreference([
            'currency' => 'USD',
            'accepts_international_projects' => false,
        ]);
        $preference->setRelation('preferredCategories', collect());
        $preference->setRelation('preferredStages', collect());
        $preference->setRelation('preferredFundingTypes', collect());
        $preference->setRelation('preferredLocations', collect());

        $calculator = new InvestorPreferenceCompletionCalculator();
        $this->assertSame(0, $calculator->calculate($preference));
    }
}
