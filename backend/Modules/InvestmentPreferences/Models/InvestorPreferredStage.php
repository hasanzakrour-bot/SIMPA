<?php

declare(strict_types=1);

namespace Modules\InvestmentPreferences\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Startups\Enums\StartupStage;

final class InvestorPreferredStage extends Model
{
    protected $fillable = ['investor_preference_id','stage','priority'];
    protected $casts = ['stage' => StartupStage::class,'priority' => 'integer'];
    public function preference(): BelongsTo { return $this->belongsTo(InvestorPreference::class, 'investor_preference_id'); }
}
