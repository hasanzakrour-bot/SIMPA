<?php

declare(strict_types=1);

namespace Modules\Profiles\Services;

final class ProfileCompletionCalculator
{
    public function calculate(array $data, array $requiredFields): int
    {
        if ($requiredFields === []) {
            return 100;
        }

        $completed = 0;

        foreach ($requiredFields as $field) {
            $value = data_get($data, $field);

            if ($value !== null && $value !== '' && $value !== []) {
                $completed++;
            }
        }

        return (int) round(($completed / count($requiredFields)) * 100);
    }
}
