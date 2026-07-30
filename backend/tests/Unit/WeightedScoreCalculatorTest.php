<?php

declare(strict_types=1);

namespace Tests\Unit;

use Modules\Matching\Services\WeightedScoreCalculator;
use PHPUnit\Framework\TestCase;

final class WeightedScoreCalculatorTest extends TestCase
{
    public function test_it_calculates_weighted_score(): void
    {
        $score = (new WeightedScoreCalculator())->calculate([
            ['raw_score' => 100, 'weight' => 20],
            ['raw_score' => 80, 'weight' => 30],
            ['raw_score' => 50, 'weight' => 50],
        ]);

        self::assertSame(69.0, $score);
    }
}
