<?php

declare(strict_types=1);

namespace Tests\Unit;

use Modules\Profiles\Services\ProfileCompletionCalculator;
use PHPUnit\Framework\TestCase;

final class ProfileCompletionCalculatorTest extends TestCase
{
    public function test_it_calculates_completion_percentage(): void
    {
        $calculator = new ProfileCompletionCalculator();

        $percentage = $calculator->calculate(
            ['name' => 'SIMPA Founder', 'phone' => '123', 'bio' => null, 'skills' => []],
            ['name', 'phone', 'bio', 'skills']
        );

        self::assertSame(50, $percentage);
    }
}
