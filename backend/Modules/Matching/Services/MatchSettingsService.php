<?php

declare(strict_types=1);

namespace Modules\Matching\Services;

use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Modules\AuditLogs\Models\AuditLog;
use Modules\Matching\Enums\MatchCriterion;
use Modules\Matching\Models\MatchSetting;

final class MatchSettingsService
{
    /** @return array<string, array{label_ar:string,label_en:string,weight:float,sort_order:int}> */
    public static function defaults(): array
    {
        return [
            MatchCriterion::CATEGORY->value => ['label_ar' => 'المجال', 'label_en' => 'Category', 'weight' => 20.0, 'sort_order' => 1],
            MatchCriterion::STAGE->value => ['label_ar' => 'مرحلة المشروع', 'label_en' => 'Startup stage', 'weight' => 10.0, 'sort_order' => 2],
            MatchCriterion::AMOUNT->value => ['label_ar' => 'مبلغ الاستثمار', 'label_en' => 'Investment amount', 'weight' => 15.0, 'sort_order' => 3],
            MatchCriterion::DEAL_TERMS->value => ['label_ar' => 'النسبة والتقييم', 'label_en' => 'Deal terms', 'weight' => 15.0, 'sort_order' => 4],
            MatchCriterion::LOCATION->value => ['label_ar' => 'الموقع', 'label_en' => 'Location', 'weight' => 10.0, 'sort_order' => 5],
            MatchCriterion::TRACTION->value => ['label_ar' => 'الأداء والمبيعات', 'label_en' => 'Traction and sales', 'weight' => 10.0, 'sort_order' => 6],
            MatchCriterion::TEAM->value => ['label_ar' => 'الفريق والخبرة', 'label_en' => 'Team and experience', 'weight' => 10.0, 'sort_order' => 7],
            MatchCriterion::RISK_CONDITIONS->value => ['label_ar' => 'المخاطر والشروط', 'label_en' => 'Risk and conditions', 'weight' => 5.0, 'sort_order' => 8],
            MatchCriterion::STRATEGIC_VALUE->value => ['label_ar' => 'القيمة الاستراتيجية', 'label_en' => 'Strategic value', 'weight' => 5.0, 'sort_order' => 9],
        ];
    }

    public function ensureDefaults(): Collection
    {
        foreach (self::defaults() as $key => $data) {
            MatchSetting::query()->firstOrCreate(
                ['key' => $key],
                [
                    'label_ar' => $data['label_ar'],
                    'label_en' => $data['label_en'],
                    'weight' => $data['weight'],
                    'is_enabled' => true,
                    'sort_order' => $data['sort_order'],
                ]
            );
        }

        return $this->all();
    }

    public function all(): Collection
    {
        return MatchSetting::query()->orderBy('sort_order')->get();
    }

    /** @return array<string, MatchSetting> */
    public function keyed(): array
    {
        return $this->ensureDefaults()
            ->filter(fn (MatchSetting $setting): bool => $setting->is_enabled)
            ->mapWithKeys(fn (MatchSetting $setting): array => [$setting->key->value => $setting])
            ->all();
    }

    public function update(User $actor, array $settings): Collection
    {
        return DB::transaction(function () use ($actor, $settings): Collection {
            $before = $this->all()->map(fn (MatchSetting $setting): array => [
                'key' => $setting->key->value,
                'weight' => (float) $setting->weight,
                'is_enabled' => $setting->is_enabled,
            ])->values()->all();

            $defaults = self::defaults();
            foreach ($settings as $item) {
                $key = (string) $item['key'];
                $default = $defaults[$key];
                MatchSetting::query()->updateOrCreate(
                    ['key' => $key],
                    [
                        'label_ar' => $default['label_ar'],
                        'label_en' => $default['label_en'],
                        'weight' => $item['weight'],
                        'is_enabled' => $item['is_enabled'] ?? true,
                        'sort_order' => $default['sort_order'],
                        'configuration' => $item['configuration'] ?? null,
                        'updated_by' => $actor->id,
                    ]
                );
            }

            $after = $this->all();
            AuditLog::query()->create([
                'actor_user_id' => $actor->id,
                'action' => 'matching.settings.updated',
                'auditable_type' => MatchSetting::class,
                'auditable_id' => null,
                'old_values' => $before,
                'new_values' => $after->map(fn (MatchSetting $setting): array => [
                    'key' => $setting->key->value,
                    'weight' => (float) $setting->weight,
                    'is_enabled' => $setting->is_enabled,
                ])->values()->all(),
                'ip_address' => request()?->ip(),
                'user_agent' => request()?->userAgent(),
                'created_at' => now(),
            ]);

            return $after;
        });
    }
}
