<?php

declare(strict_types=1);

namespace Modules\Startups\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Categories\Resources\StartupCategoryResource;
use Modules\StartupDocuments\Resources\StartupDocumentResource;
use Modules\StartupTeams\Resources\StartupTeamMemberResource;
use Modules\Startups\Resources\StartupProjectLinkResource;

final class StartupProjectResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $user = $request->user();
        $canSeePrivateFinancials = ! $this->financials_private
            || $user?->id === $this->owner_user_id
            || $user?->can('startups.review') === true;

        return [
            'id' => $this->id,
            'owner_user_id' => $this->owner_user_id,
            'slug' => $this->slug,
            'status' => $this->status->value,
            'profile_completion_score' => $this->profile_completion_score,
            'workflow_version' => $this->workflow_version,
            'basic' => [
                'name_ar' => $this->name_ar,
                'name_en' => $this->name_en,
                'tagline' => $this->tagline,
                'short_description' => $this->short_description,
                'detailed_description' => $this->detailed_description,
                'started_at' => $this->started_at?->toDateString(),
                'project_type' => $this->project_type->value,
                'legal_registration_status' => $this->legal_registration_status->value,
                'legal_company_name' => $this->legal_company_name,
                'commercial_registration_number' => $this->commercial_registration_number,
                'website_url' => $this->website_url,
                'pitch_video_url' => $this->pitch_video_url,
                'pitch_video_duration_seconds' => $this->pitch_video_duration_seconds,
                'presentation_language' => $this->presentation_language,
            ],
            'taxonomy' => [
                'primary_category' => new StartupCategoryResource($this->whenLoaded('primaryCategory')),
                'categories' => StartupCategoryResource::collection($this->whenLoaded('categories')),
                'tags' => $this->whenLoaded('tags', fn () => $this->tags->map(fn ($tag): array => [
                    'id' => $tag->id,
                    'name' => $tag->name,
                    'slug' => $tag->slug,
                ])),
            ],
            'problem_solution' => [
                'problem_statement' => $this->problem_statement,
                'problem_audience' => $this->problem_audience,
                'problem_size' => $this->problem_size,
                'solution_description' => $this->solution_description,
                'solution_workflow' => $this->solution_workflow,
                'value_proposition' => $this->value_proposition,
                'competitive_advantage' => $this->competitive_advantage,
                'defensibility' => $this->defensibility,
                'current_alternatives' => $this->current_alternatives,
                'impact_summary' => $this->impact_summary,
            ],
            'market' => [
                'customer_type' => $this->customer_type?->value,
                'target_audience' => $this->target_audience,
                'target_market_summary' => $this->target_market_summary,
                'international_expansion' => $this->international_expansion,
                'tam' => $this->tam !== null ? (float) $this->tam : null,
                'sam' => $this->sam !== null ? (float) $this->sam : null,
                'som' => $this->som !== null ? (float) $this->som : null,
                'go_to_market_strategy' => $this->go_to_market_strategy,
                'customer_acquisition_channels' => $this->customer_acquisition_channels,
            ],
            'traction' => [
                'stage' => $this->stage->value,
                'completion_percentage' => $this->completion_percentage,
                'completed_work' => $this->completed_work,
                'remaining_work' => $this->remaining_work,
                'expected_launch_date' => $this->expected_launch_date?->toDateString(),
                'registered_users' => $this->registered_users,
                'monthly_active_users' => $this->monthly_active_users,
                'paying_customers' => $this->paying_customers,
                'growth_rate' => $this->growth_rate !== null ? (float) $this->growth_rate : null,
                'retention_rate' => $this->retention_rate !== null ? (float) $this->retention_rate : null,
                'churn_rate' => $this->churn_rate !== null ? (float) $this->churn_rate : null,
                'downloads_count' => $this->downloads_count,
                'transactions_count' => $this->transactions_count,
                'milestones' => StartupMilestoneResource::collection($this->whenLoaded('milestones')),
            ],
            'business_model' => [
                'revenue_model' => $this->revenue_model,
                'revenue_sources' => $this->revenue_sources,
                'pricing_summary' => $this->pricing_summary,
                'financials_private' => $this->financials_private,
                'monthly_revenue' => $this->when($canSeePrivateFinancials, $this->monthly_revenue !== null ? (float) $this->monthly_revenue : null),
                'annual_revenue' => $this->when($canSeePrivateFinancials, $this->annual_revenue !== null ? (float) $this->annual_revenue : null),
                'monthly_expenses' => $this->when($canSeePrivateFinancials, $this->monthly_expenses !== null ? (float) $this->monthly_expenses : null),
                'burn_rate' => $this->when($canSeePrivateFinancials, $this->burn_rate !== null ? (float) $this->burn_rate : null),
                'runway_months' => $this->when($canSeePrivateFinancials, $this->runway_months),
            ],
            'location' => [
                'country' => $this->country,
                'governorate' => $this->governorate,
                'city' => $this->city,
                'operating_scope' => $this->operating_scope->value,
                'physical_headquarters_required' => $this->physical_headquarters_required,
                'remote_work_supported' => $this->remote_work_supported,
                'headquarters_location' => $this->headquarters_location,
                'expansion_regions' => $this->expansion_regions,
            ],

            'team' => StartupTeamMemberResource::collection($this->whenLoaded('teamMembers')),
            'metrics' => StartupMetricResource::collection($this->whenLoaded('metrics')),
            'financials' => $this->when(
                $this->relationLoaded('financials'),
                StartupFinancialResource::collection(
                    $canSeePrivateFinancials
                        ? $this->financials
                        : $this->financials->filter(fn ($row): bool => $row->visibility->value === 'public')
                )
            ),
            'competitors' => StartupCompetitorResource::collection($this->whenLoaded('competitors')),
            'structured_markets' => StartupMarketResource::collection($this->whenLoaded('markets')),
            'partnerships' => StartupPartnershipResource::collection($this->whenLoaded('partnerships')),
            'ownerships' => $this->when(
                $user?->id === $this->owner_user_id || $user?->can('startups.review') === true,
                StartupOwnershipResource::collection($this->whenLoaded('ownerships'))
            ),
            'funding_request' => new StartupFundingRequestResource($this->whenLoaded('fundingRequest')),
            'documents' => StartupDocumentResource::collection($this->whenLoaded('documents')),
            'links' => StartupProjectLinkResource::collection($this->whenLoaded('links')),
            'review' => $this->when(
                $user?->id === $this->owner_user_id || $user?->can('startups.review') === true,
                [
                    'reviewed_by' => $this->reviewed_by,
                    'reviewed_at' => $this->reviewed_at?->toISOString(),
                    'review_notes' => $this->review_notes,
                    'changes_requested' => $this->changes_requested,
                    'status_history' => StartupStatusHistoryResource::collection($this->whenLoaded('statusHistories')),
                ]
            ),
            'submitted_at' => $this->submitted_at?->toISOString(),
            'published_at' => $this->published_at?->toISOString(),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
