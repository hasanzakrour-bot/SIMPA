<?php

declare(strict_types=1);

namespace Modules\Startups\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class StartupFundingRequestResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'amount_requested' => (float) $this->amount_requested,
            'currency' => $this->currency,
            'minimum_investment' => $this->minimum_investment !== null ? (float) $this->minimum_investment : null,
            'maximum_investment' => $this->maximum_investment !== null ? (float) $this->maximum_investment : null,
            'round_type' => $this->round_type->value,
            'equity_offered_percentage' => $this->equity_offered_percentage !== null
                ? (float) $this->equity_offered_percentage
                : null,
            'equity_negotiable' => $this->equity_negotiable,
            'minimum_equity_percentage' => $this->minimum_equity_percentage !== null
                ? (float) $this->minimum_equity_percentage
                : null,
            'maximum_equity_percentage' => $this->maximum_equity_percentage !== null
                ? (float) $this->maximum_equity_percentage
                : null,
            'pre_money_valuation' => $this->pre_money_valuation !== null ? (float) $this->pre_money_valuation : null,
            'post_money_valuation' => $this->post_money_valuation !== null ? (float) $this->post_money_valuation : null,
            'has_existing_investors' => $this->has_existing_investors,
            'previously_raised_amount' => (float) $this->previously_raised_amount,
            'distributed_equity_percentage' => (float) $this->distributed_equity_percentage,
            'fundraising_deadline' => $this->fundraising_deadline?->toDateString(),
            'accepts_multiple_investors' => $this->accepts_multiple_investors,
            'maximum_investors' => $this->maximum_investors,
            'strategic_investor_required' => $this->strategic_investor_required,
            'accepts_foreign_investors' => $this->accepts_foreign_investors,
            'support_needed' => $this->support_needed,
            'allocations' => FundingAllocationResource::collection($this->whenLoaded('allocations')),
        ];
    }
}
