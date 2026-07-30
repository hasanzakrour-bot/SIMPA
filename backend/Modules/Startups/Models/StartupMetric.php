<?php

declare(strict_types=1);

namespace Modules\Startups\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Startups\Enums\StartupMetricKey;

final class StartupMetric extends Model
{
    protected $fillable = ['startup_project_id','metric_key','label','value','unit','period_start','period_end','recorded_at','is_public','notes'];
    protected $casts = ['metric_key'=>StartupMetricKey::class,'value'=>'decimal:4','period_start'=>'date','period_end'=>'date','recorded_at'=>'datetime','is_public'=>'boolean'];
    public function project(): BelongsTo { return $this->belongsTo(StartupProject::class, 'startup_project_id'); }
}
