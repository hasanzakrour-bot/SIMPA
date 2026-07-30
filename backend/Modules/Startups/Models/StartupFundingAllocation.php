<?php

declare(strict_types=1);

namespace Modules\Startups\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Startups\Enums\FundingAllocationCategory;

final class StartupFundingAllocation extends Model
{
    protected $fillable = [
        'startup_funding_request_id', 'category', 'custom_label', 'percentage', 'amount',
    ];

    protected $casts = [
        'category' => FundingAllocationCategory::class,
        'percentage' => 'decimal:2',
        'amount' => 'decimal:2',
    ];

    public function fundingRequest(): BelongsTo
    {
        return $this->belongsTo(StartupFundingRequest::class, 'startup_funding_request_id');
    }
}
