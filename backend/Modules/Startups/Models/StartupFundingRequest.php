<?php

declare(strict_types=1);

namespace Modules\Startups\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Startups\Enums\FundingRoundType;

final class StartupFundingRequest extends Model
{
    protected $fillable = [
        'startup_project_id', 'amount_requested', 'currency', 'minimum_investment',
        'maximum_investment', 'round_type', 'equity_offered_percentage',
        'equity_negotiable', 'minimum_equity_percentage', 'maximum_equity_percentage',
        'pre_money_valuation', 'post_money_valuation', 'has_existing_investors',
        'previously_raised_amount', 'distributed_equity_percentage', 'fundraising_deadline',
        'accepts_multiple_investors', 'maximum_investors', 'strategic_investor_required',
        'accepts_foreign_investors', 'support_needed',
    ];

    protected $casts = [
        'round_type' => FundingRoundType::class,
        'amount_requested' => 'decimal:2',
        'minimum_investment' => 'decimal:2',
        'maximum_investment' => 'decimal:2',
        'equity_offered_percentage' => 'decimal:2',
        'minimum_equity_percentage' => 'decimal:2',
        'maximum_equity_percentage' => 'decimal:2',
        'pre_money_valuation' => 'decimal:2',
        'post_money_valuation' => 'decimal:2',
        'previously_raised_amount' => 'decimal:2',
        'distributed_equity_percentage' => 'decimal:2',
        'equity_negotiable' => 'boolean',
        'has_existing_investors' => 'boolean',
        'accepts_multiple_investors' => 'boolean',
        'strategic_investor_required' => 'boolean',
        'accepts_foreign_investors' => 'boolean',
        'fundraising_deadline' => 'date',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(StartupProject::class, 'startup_project_id');
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(StartupFundingAllocation::class)->orderBy('id');
    }
}
