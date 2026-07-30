<?php

declare(strict_types=1);

namespace Modules\Startups\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Startups\Enums\PartnershipStatus;

final class StartupPartnership extends Model
{
    protected $fillable = ['startup_project_id','partner_name','partner_type','status','website_url','started_at','ended_at','summary','value_provided','strategic_value','is_public'];
    protected $casts = ['status'=>PartnershipStatus::class,'started_at'=>'date','ended_at'=>'date','is_public'=>'boolean'];
    public function project(): BelongsTo { return $this->belongsTo(StartupProject::class, 'startup_project_id'); }
}
