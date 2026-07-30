<?php

declare(strict_types=1);

namespace Modules\Matching\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class ProjectMatchResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $user = $request->user();
        $canSeeInvestorIdentity = $user !== null && (
            (int) $user->id === (int) $this->investor_user_id
            || $user->hasAnyRole(['super_admin', 'reviewer'])
        );
        $investorProfile = $this->relationLoaded('investor') ? $this->investor->investorProfile : null;

        return [
            'id' => $this->id,
            'score' => (float) $this->score,
            'is_eligible' => (bool) $this->is_eligible,
            'has_exclusions' => (bool) $this->has_exclusions,
            'exclusion_reasons' => $this->exclusion_reasons ?? [],
            'strengths' => $this->strengths ?? [],
            'weaknesses' => $this->weaknesses ?? [],
            'suggestions' => $this->suggestions ?? [],
            'algorithm_version' => $this->algorithm_version?->value,
            'calculated_at' => $this->calculated_at?->toISOString(),
            'expires_at' => $this->expires_at?->toISOString(),
            'project' => $this->whenLoaded('project', fn (): array => [
                'id' => $this->project->id,
                'name_ar' => $this->project->name_ar,
                'name_en' => $this->project->name_en,
                'slug' => $this->project->slug,
                'stage' => $this->project->stage?->value,
                'location' => [
                    'country_id' => $this->project->country_id,
                    'country_name_ar' => $this->project->country?->name_ar,
                    'country_name_en' => $this->project->country?->name_en,
                ],
                'primary_category' => $this->project->primaryCategory === null ? null : [
                    'id' => $this->project->primaryCategory->id,
                    'name_ar' => $this->project->primaryCategory->name_ar,
                    'name_en' => $this->project->primaryCategory->name_en,
                ],
                'funding' => $this->project->fundingRequest === null ? null : [
                    'amount_requested' => (float) $this->project->fundingRequest->amount_requested,
                    'minimum_investment' => $this->project->fundingRequest->minimum_investment === null
                        ? null : (float) $this->project->fundingRequest->minimum_investment,
                    'currency' => $this->project->fundingRequest->currency,
                    'equity_offered_percentage' => $this->project->fundingRequest->equity_offered_percentage === null
                        ? null : (float) $this->project->fundingRequest->equity_offered_percentage,
                    'equity_negotiable' => (bool) $this->project->fundingRequest->equity_negotiable,
                ],
            ]),
            'investor' => $this->whenLoaded('investor', fn (): array => [
                'reference' => 'INV-'.str_pad((string) $this->investor_user_id, 6, '0', STR_PAD_LEFT),
                'id' => $canSeeInvestorIdentity ? $this->investor_user_id : null,
                'name' => $canSeeInvestorIdentity ? $this->investor->name : null,
                'email' => $canSeeInvestorIdentity ? $this->investor->email : null,
                'type' => $investorProfile?->investor_type?->value,
                'identity_hidden' => ! $canSeeInvestorIdentity,
            ]),
            'details' => MatchScoreDetailResource::collection($this->whenLoaded('details')),
        ];
    }
}
