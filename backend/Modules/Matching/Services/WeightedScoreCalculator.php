<?php

declare(strict_types=1);

namespace Modules\Matching\Services;

final class WeightedScoreCalculator
{
    /**
     * @param array<int, array{raw_score: float|int, weight: float|int}> $details
     */
    public function calculate(array $details): float
    {
        $score = 0.0;

        foreach ($details as $detail) {
            $score += ((float) $detail['raw_score'] / 100) * (float) $detail['weight'];
        }

        return round(max(0, min(100, $score)), 2);
    }
}
