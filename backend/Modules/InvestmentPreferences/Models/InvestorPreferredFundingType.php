<?php

declare(strict_types=1);

namespace Modules\InvestmentPreferences\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\InvestmentPreferences\Enums\FundingInstrument;

final class InvestorPreferredFundingType extends Model
{
    protected $fillable = ['investor_preference_id','funding_type','priority'];
    protected $casts = ['funding_type' => FundingInstrument::class,'priority' => 'integer'];
    public function preference(): BelongsTo { return $this->belongsTo(InvestorPreference::class, 'investor_preference_id'); }
}
