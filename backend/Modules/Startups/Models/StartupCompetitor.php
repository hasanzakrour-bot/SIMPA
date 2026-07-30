<?php

declare(strict_types=1);

namespace Modules\Startups\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Startups\Enums\CompetitorType;

final class StartupCompetitor extends Model
{
    protected $fillable = ['startup_project_id','name','competitor_type','website_url','strengths','weaknesses','differentiation','estimated_market_share','is_public','sort_order'];
    protected $casts = ['competitor_type'=>CompetitorType::class,'estimated_market_share'=>'decimal:2','is_public'=>'boolean'];
    public function project(): BelongsTo { return $this->belongsTo(StartupProject::class, 'startup_project_id'); }
}
