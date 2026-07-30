<?php

declare(strict_types=1);

namespace Modules\Startups\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Startups\Enums\FundingAllocationCategory;
use Modules\Startups\Models\StartupFundingRequest;

final class FundingAllocationService
{
    /** @param array<int, array<string, mixed>> $allocations */
    public function replace(StartupFundingRequest $fundingRequest, array $allocations): StartupFundingRequest
    {
        $total = round((float) collect($allocations)->sum(fn (array $item): float => (float) $item['percentage']), 2);

        if ($total !== 100.00) {
            throw ValidationException::withMessages([
                'allocations' => ['يجب أن يساوي مجموع نسب استخدام مبلغ الاستثمار 100%.'],
            ]);
        }

        $duplicateCategories = collect($allocations)
            ->pluck('category')
            ->duplicates();

        if ($duplicateCategories->isNotEmpty()) {
            throw ValidationException::withMessages([
                'allocations' => ['لا يمكن تكرار بند استخدام الاستثمار نفسه.'],
            ]);
        }

        DB::transaction(function () use ($fundingRequest, $allocations): void {
            $fundingRequest->allocations()->delete();

            foreach ($allocations as $allocation) {
                $category = FundingAllocationCategory::from($allocation['category']);
                $percentage = round((float) $allocation['percentage'], 2);

                if ($category === FundingAllocationCategory::OTHER && blank($allocation['custom_label'] ?? null)) {
                    throw ValidationException::withMessages([
                        'allocations' => ['يجب تحديد اسم البند عند اختيار other.'],
                    ]);
                }

                $fundingRequest->allocations()->create([
                    'category' => $category,
                    'custom_label' => $allocation['custom_label'] ?? null,
                    'percentage' => $percentage,
                    'amount' => round(((float) $fundingRequest->amount_requested * $percentage) / 100, 2),
                ]);
            }
        });

        return $fundingRequest->fresh('allocations');
    }
}
