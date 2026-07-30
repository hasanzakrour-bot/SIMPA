<?php

declare(strict_types=1);

namespace Modules\InvestmentPreferences\Services;

use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Modules\AuditLogs\Models\AuditLog;
use Modules\InvestmentPreferences\Models\InvestorPreference;

final class InvestorPreferenceService
{
    private const RELATION_KEYS = [
        'preferred_category_ids','excluded_category_ids','preferred_locations','excluded_locations',
        'preferred_stages','preferred_funding_types',
    ];

    public function __construct(private readonly InvestorPreferenceCompletionCalculator $completionCalculator)
    {
    }

    public function getOrCreate(User $user): InvestorPreference
    {
        $preference = InvestorPreference::query()->firstOrCreate(
            ['user_id' => $user->id],
            ['currency' => 'USD']
        );

        return $this->load($preference);
    }

    public function update(User $user, array $data): InvestorPreference
    {
        return DB::transaction(function () use ($user, $data): InvestorPreference {
            $preference = InvestorPreference::query()->firstOrNew(['user_id' => $user->id]);
            $oldValues = $preference->exists ? $preference->getAttributes() : [];
            $preference->fill(Arr::except($data, self::RELATION_KEYS));
            $preference->user_id = $user->id;
            $preference->currency = strtoupper((string) ($data['currency'] ?? $preference->currency ?? 'USD'));
            $preference->save();

            if (array_key_exists('preferred_category_ids', $data)) {
                $sync = [];
                foreach (array_values($data['preferred_category_ids']) as $index => $categoryId) {
                    $sync[(int) $categoryId] = ['priority' => $index + 1];
                }
                $preference->preferredCategories()->sync($sync);
            }
            if (array_key_exists('excluded_category_ids', $data)) {
                $preference->excludedCategories()->sync(array_map('intval', $data['excluded_category_ids']));
            }
            if (array_key_exists('preferred_locations', $data)) {
                $preference->preferredLocations()->delete();
                foreach (array_values($data['preferred_locations']) as $index => $location) {
                    $preference->preferredLocations()->create([
                        'country_id' => $location['country_id'],
                        'governorate_id' => $location['governorate_id'] ?? null,
                        'city_id' => $location['city_id'] ?? null,
                        'priority' => $index + 1,
                    ]);
                }
            }
            if (array_key_exists('excluded_locations', $data)) {
                $preference->excludedLocations()->delete();
                $preference->excludedLocations()->createMany($data['excluded_locations']);
            }
            if (array_key_exists('preferred_stages', $data)) {
                $preference->preferredStages()->delete();
                foreach (array_values($data['preferred_stages']) as $index => $stage) {
                    $preference->preferredStages()->create(['stage' => $stage, 'priority' => $index + 1]);
                }
            }
            if (array_key_exists('preferred_funding_types', $data)) {
                $preference->preferredFundingTypes()->delete();
                foreach (array_values($data['preferred_funding_types']) as $index => $fundingType) {
                    $preference->preferredFundingTypes()->create(['funding_type' => $fundingType, 'priority' => $index + 1]);
                }
            }

            $preference->completion_percentage = $this->completionCalculator->calculate($preference);
            $preference->save();

            if ($user->investorProfile()->exists() && isset($data['available_amount'])) {
                $user->investorProfile()->update([
                    'total_investment_capacity' => $data['available_amount'],
                    'capacity_currency' => $preference->currency,
                ]);
            }

            AuditLog::query()->create([
                'actor_user_id' => $user->id,
                'action' => 'investor.preferences.updated',
                'auditable_type' => InvestorPreference::class,
                'auditable_id' => $preference->id,
                'old_values' => $oldValues,
                'new_values' => [
                    'attributes' => $preference->getAttributes(),
                    'preferred_categories_count' => $preference->preferredCategories()->count(),
                    'excluded_categories_count' => $preference->excludedCategories()->count(),
                    'preferred_locations_count' => $preference->preferredLocations()->count(),
                    'excluded_locations_count' => $preference->excludedLocations()->count(),
                ],
                'ip_address' => request()?->ip(),
                'user_agent' => request()?->userAgent(),
                'created_at' => now(),
            ]);

            return $this->load($preference->fresh());
        });
    }

    private function load(InvestorPreference $preference): InvestorPreference
    {
        return $preference->load([
            'preferredCategories:id,parent_id,name_ar,name_en,slug',
            'excludedCategories:id,parent_id,name_ar,name_en,slug',
            'preferredLocations.country:id,iso2,name_ar,name_en',
            'preferredLocations.governorate:id,country_id,name_ar,name_en',
            'preferredLocations.city:id,country_id,governorate_id,name_ar,name_en',
            'excludedLocations.country:id,iso2,name_ar,name_en',
            'excludedLocations.governorate:id,country_id,name_ar,name_en',
            'excludedLocations.city:id,country_id,governorate_id,name_ar,name_en',
            'preferredStages','preferredFundingTypes',
        ]);
    }
}
