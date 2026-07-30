<?php

declare(strict_types=1);

namespace Modules\InvestmentPreferences\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Modules\InvestmentPreferences\Enums\ExitStrategy;
use Modules\InvestmentPreferences\Enums\FundingInstrument;
use Modules\InvestmentPreferences\Enums\InvestmentFrequency;
use Modules\InvestmentPreferences\Enums\RiskLevel;
use Modules\Locations\Models\City;
use Modules\Locations\Models\Governorate;
use Modules\Startups\Enums\StartupStage;

final class UpdateInvestorPreferenceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('investor') === true;
    }

    public function rules(): array
    {
        return [
            'available_amount' => ['nullable','numeric','min:0'],
            'currency' => ['required','string','size:3'],
            'min_investment_per_project' => ['nullable','numeric','min:0'],
            'max_investment_per_project' => ['nullable','numeric','min:0'],
            'target_projects_count' => ['nullable','integer','min:1','max:10000'],
            'remaining_amount' => ['nullable','numeric','min:0'],
            'investment_frequency' => ['nullable', Rule::in(array_column(InvestmentFrequency::cases(), 'value'))],
            'can_co_invest' => ['sometimes','boolean'],
            'can_lead_round' => ['sometimes','boolean'],
            'needs_co_investors' => ['sometimes','boolean'],
            'accepts_remote_projects' => ['sometimes','boolean'],
            'accepts_international_projects' => ['sometimes','boolean'],
            'preferred_team_size_min' => ['nullable','integer','min:1','max:100000'],
            'preferred_team_size_max' => ['nullable','integer','min:1','max:100000'],
            'min_completion_percentage' => ['nullable','integer','min:0','max:100'],
            'min_annual_revenue' => ['nullable','numeric','min:0'],
            'min_customers' => ['nullable','integer','min:0'],
            'min_growth_rate' => ['nullable','numeric','min:-100','max:100000'],
            'requires_mvp' => ['sometimes','boolean'],
            'requires_sales' => ['sometimes','boolean'],
            'requires_registered_company' => ['sometimes','boolean'],
            'target_ownership_percentage' => ['nullable','numeric','min:0.01','max:100'],
            'min_ownership_percentage' => ['nullable','numeric','min:0.01','max:100'],
            'max_ownership_percentage' => ['nullable','numeric','min:0.01','max:100'],
            'ownership_negotiable' => ['sometimes','boolean'],
            'min_valuation' => ['nullable','numeric','min:0'],
            'max_valuation' => ['nullable','numeric','min:0'],
            'risk_level' => ['nullable', Rule::in(array_column(RiskLevel::cases(), 'value'))],
            'expected_payback_months' => ['nullable','integer','min:1','max:1200'],
            'expected_holding_years' => ['nullable','integer','min:1','max:100'],
            'expected_return_percentage' => ['nullable','numeric','min:0','max:100000'],
            'exit_strategy' => ['nullable', Rule::in(array_column(ExitStrategy::cases(), 'value'))],
            'cares_about_impact' => ['sometimes','boolean'],
            'board_seat_required' => ['sometimes','boolean'],
            'voting_rights_required' => ['sometimes','boolean'],
            'decision_participation_required' => ['sometimes','boolean'],
            'offers_mentorship' => ['sometimes','boolean'],
            'offers_network_access' => ['sometimes','boolean'],
            'offers_technical_support' => ['sometimes','boolean'],
            'offers_marketing_support' => ['sometimes','boolean'],
            'offers_legal_support' => ['sometimes','boolean'],
            'exclude_without_mvp' => ['sometimes','boolean'],
            'exclude_without_sales' => ['sometimes','boolean'],
            'exclude_above_budget' => ['sometimes','boolean'],
            'exclude_below_ownership' => ['sometimes','boolean'],
            'exclude_non_negotiable' => ['sometimes','boolean'],
            'exclude_unregistered_company' => ['sometimes','boolean'],
            'excluded_risk_levels' => ['sometimes','array'],
            'excluded_risk_levels.*' => [Rule::in(array_column(RiskLevel::cases(), 'value'))],

            'preferred_category_ids' => ['sometimes','array','max:100'],
            'preferred_category_ids.*' => ['integer','distinct','exists:startup_categories,id'],
            'excluded_category_ids' => ['sometimes','array','max:100'],
            'excluded_category_ids.*' => ['integer','distinct','exists:startup_categories,id'],

            'preferred_stages' => ['sometimes','array','max:20'],
            'preferred_stages.*' => [Rule::in(array_column(StartupStage::cases(), 'value'))],
            'preferred_funding_types' => ['sometimes','array','max:20'],
            'preferred_funding_types.*' => [Rule::in(array_column(FundingInstrument::cases(), 'value'))],

            'preferred_locations' => ['sometimes','array','max:100'],
            'preferred_locations.*.country_id' => ['required','integer','exists:countries,id'],
            'preferred_locations.*.governorate_id' => ['nullable','integer','exists:governorates,id'],
            'preferred_locations.*.city_id' => ['nullable','integer','exists:cities,id'],
            'excluded_locations' => ['sometimes','array','max:100'],
            'excluded_locations.*.country_id' => ['required','integer','exists:countries,id'],
            'excluded_locations.*.governorate_id' => ['nullable','integer','exists:governorates,id'],
            'excluded_locations.*.city_id' => ['nullable','integer','exists:cities,id'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $this->validateRanges($validator);
            $this->validateCategoryOverlap($validator);
            $this->validateLocations($validator, 'preferred_locations');
            $this->validateLocations($validator, 'excluded_locations');
            $this->validateLocationOverlap($validator);
        });
    }

    private function validateRanges(Validator $validator): void
    {
        $pairs = [
            ['min_investment_per_project','max_investment_per_project','يجب ألا يتجاوز الحد الأدنى للاستثمار الحد الأعلى.'],
            ['preferred_team_size_min','preferred_team_size_max','يجب ألا يتجاوز الحد الأدنى لحجم الفريق الحد الأعلى.'],
            ['min_ownership_percentage','max_ownership_percentage','يجب ألا تتجاوز نسبة الملكية الدنيا النسبة العليا.'],
            ['min_valuation','max_valuation','يجب ألا يتجاوز التقييم الأدنى التقييم الأعلى.'],
        ];
        foreach ($pairs as [$minKey, $maxKey, $message]) {
            $min = $this->input($minKey);
            $max = $this->input($maxKey);
            if ($min !== null && $max !== null && (float) $min > (float) $max) {
                $validator->errors()->add($maxKey, $message);
            }
        }

        $target = $this->input('target_ownership_percentage');
        $min = $this->input('min_ownership_percentage');
        $max = $this->input('max_ownership_percentage');
        if ($target !== null && $min !== null && (float) $target < (float) $min) {
            $validator->errors()->add('target_ownership_percentage', 'يجب أن تكون النسبة المستهدفة ضمن نطاق الملكية المحدد.');
        }
        if ($target !== null && $max !== null && (float) $target > (float) $max) {
            $validator->errors()->add('target_ownership_percentage', 'يجب أن تكون النسبة المستهدفة ضمن نطاق الملكية المحدد.');
        }

        $available = $this->input('available_amount');
        $remaining = $this->input('remaining_amount');
        if ($available !== null && $remaining !== null && (float) $remaining > (float) $available) {
            $validator->errors()->add('remaining_amount', 'لا يمكن أن يتجاوز المبلغ المتبقي إجمالي المبلغ المتاح.');
        }
    }

    private function validateCategoryOverlap(Validator $validator): void
    {
        $preferred = array_map('intval', $this->input('preferred_category_ids', []));
        $excluded = array_map('intval', $this->input('excluded_category_ids', []));
        if (array_intersect($preferred, $excluded) !== []) {
            $validator->errors()->add('excluded_category_ids', 'لا يمكن أن يكون المجال مفضلاً ومستبعدًا في الوقت نفسه.');
        }
    }

    private function validateLocations(Validator $validator, string $key): void
    {
        foreach ($this->input($key, []) as $index => $location) {
            $countryId = (int) ($location['country_id'] ?? 0);
            $governorateId = isset($location['governorate_id']) ? (int) $location['governorate_id'] : null;
            $cityId = isset($location['city_id']) ? (int) $location['city_id'] : null;

            if ($governorateId !== null) {
                $valid = Governorate::query()->whereKey($governorateId)->where('country_id', $countryId)->exists();
                if (! $valid) {
                    $validator->errors()->add("{$key}.{$index}.governorate_id", 'المحافظة لا تتبع الدولة المحددة.');
                }
            }

            if ($cityId !== null) {
                $city = City::query()->find($cityId);
                if ($city === null || $city->country_id !== $countryId || ($governorateId !== null && $city->governorate_id !== $governorateId)) {
                    $validator->errors()->add("{$key}.{$index}.city_id", 'المدينة لا تتبع الموقع المحدد.');
                }
            }
        }
    }

    private function validateLocationOverlap(Validator $validator): void
    {
        $key = static fn (array $location): string => implode(':', [
            (int) ($location['country_id'] ?? 0),
            (int) ($location['governorate_id'] ?? 0),
            (int) ($location['city_id'] ?? 0),
        ]);
        $preferred = array_map($key, $this->input('preferred_locations', []));
        $excluded = array_map($key, $this->input('excluded_locations', []));
        if (array_intersect($preferred, $excluded) !== []) {
            $validator->errors()->add('excluded_locations', 'لا يمكن أن يكون الموقع مفضلاً ومستبعدًا في الوقت نفسه.');
        }
    }
}
