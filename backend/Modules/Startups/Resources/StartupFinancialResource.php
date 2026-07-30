<?php

declare(strict_types=1);

namespace Modules\Startups\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class StartupFinancialResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'period_type' => $this->period_type->value,
            'period_start' => $this->period_start->toDateString(),
            'period_end' => $this->period_end->toDateString(),
            'currency' => $this->currency,
            'revenue' => (float) $this->revenue,
            'cost_of_goods_sold' => (float) $this->cost_of_goods_sold,
            'gross_profit' => (float) $this->gross_profit,
            'operating_expenses' => (float) $this->operating_expenses,
            'net_profit_loss' => (float) $this->net_profit_loss,
            'cash_balance' => $this->cash_balance !== null ? (float) $this->cash_balance : null,
            'burn_rate' => $this->burn_rate !== null ? (float) $this->burn_rate : null,
            'runway_months' => $this->runway_months,
            'cac' => $this->cac !== null ? (float) $this->cac : null,
            'ltv' => $this->ltv !== null ? (float) $this->ltv : null,
            'gross_margin' => $this->gross_margin !== null ? (float) $this->gross_margin : null,
            'visibility' => $this->visibility->value,
            'source' => $this->source,
            'is_audited' => $this->is_audited,
            'notes' => $this->notes,
        ];
    }
}
