<?php

declare(strict_types=1);

namespace Modules\InvestmentPreferences\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class InvestorPreferenceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'capacity' => [
                'available_amount' => $this->available_amount,
                'currency' => $this->currency,
                'min_investment_per_project' => $this->min_investment_per_project,
                'max_investment_per_project' => $this->max_investment_per_project,
                'target_projects_count' => $this->target_projects_count,
                'remaining_amount' => $this->remaining_amount,
                'investment_frequency' => $this->investment_frequency?->value,
                'can_co_invest' => $this->can_co_invest,
                'can_lead_round' => $this->can_lead_round,
                'needs_co_investors' => $this->needs_co_investors,
            ],
            'project_requirements' => [
                'accepts_remote_projects' => $this->accepts_remote_projects,
                'accepts_international_projects' => $this->accepts_international_projects,
                'preferred_team_size_min' => $this->preferred_team_size_min,
                'preferred_team_size_max' => $this->preferred_team_size_max,
                'min_completion_percentage' => $this->min_completion_percentage,
                'min_annual_revenue' => $this->min_annual_revenue,
                'min_customers' => $this->min_customers,
                'min_growth_rate' => $this->min_growth_rate,
                'requires_mvp' => $this->requires_mvp,
                'requires_sales' => $this->requires_sales,
                'requires_registered_company' => $this->requires_registered_company,
            ],
            'deal_terms' => [
                'target_ownership_percentage' => $this->target_ownership_percentage,
                'min_ownership_percentage' => $this->min_ownership_percentage,
                'max_ownership_percentage' => $this->max_ownership_percentage,
                'ownership_negotiable' => $this->ownership_negotiable,
                'min_valuation' => $this->min_valuation,
                'max_valuation' => $this->max_valuation,
                'risk_level' => $this->risk_level?->value,
                'expected_payback_months' => $this->expected_payback_months,
                'expected_holding_years' => $this->expected_holding_years,
                'expected_return_percentage' => $this->expected_return_percentage,
                'exit_strategy' => $this->exit_strategy?->value,
            ],
            'strategic_value' => [
                'cares_about_impact' => $this->cares_about_impact,
                'board_seat_required' => $this->board_seat_required,
                'voting_rights_required' => $this->voting_rights_required,
                'decision_participation_required' => $this->decision_participation_required,
                'offers_mentorship' => $this->offers_mentorship,
                'offers_network_access' => $this->offers_network_access,
                'offers_technical_support' => $this->offers_technical_support,
                'offers_marketing_support' => $this->offers_marketing_support,
                'offers_legal_support' => $this->offers_legal_support,
            ],
            'exclusion_rules' => [
                'exclude_without_mvp' => $this->exclude_without_mvp,
                'exclude_without_sales' => $this->exclude_without_sales,
                'exclude_above_budget' => $this->exclude_above_budget,
                'exclude_below_ownership' => $this->exclude_below_ownership,
                'exclude_non_negotiable' => $this->exclude_non_negotiable,
                'exclude_unregistered_company' => $this->exclude_unregistered_company,
                'excluded_risk_levels' => $this->excluded_risk_levels ?? [],
            ],
            'preferred_categories' => $this->whenLoaded('preferredCategories', fn () => $this->preferredCategories->map(fn ($category): array => [
                'id' => $category->id,
                'name_ar' => $category->name_ar,
                'name_en' => $category->name_en,
                'slug' => $category->slug,
                'priority' => (int) $category->pivot->priority,
            ])->values()),
            'excluded_categories' => $this->whenLoaded('excludedCategories', fn () => $this->excludedCategories->map(fn ($category): array => [
                'id' => $category->id,
                'name_ar' => $category->name_ar,
                'name_en' => $category->name_en,
                'slug' => $category->slug,
            ])->values()),
            'preferred_locations' => InvestorLocationPreferenceResource::collection($this->whenLoaded('preferredLocations')),
            'excluded_locations' => InvestorLocationPreferenceResource::collection($this->whenLoaded('excludedLocations')),
            'preferred_stages' => $this->whenLoaded('preferredStages', fn () => $this->preferredStages->map(fn ($item): array => [
                'value' => $item->stage->value,
                'priority' => $item->priority,
            ])->values()),
            'preferred_funding_types' => $this->whenLoaded('preferredFundingTypes', fn () => $this->preferredFundingTypes->map(fn ($item): array => [
                'value' => $item->funding_type->value,
                'priority' => $item->priority,
            ])->values()),
            'completion_percentage' => $this->completion_percentage,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
