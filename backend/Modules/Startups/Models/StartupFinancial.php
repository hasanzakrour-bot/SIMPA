<?php

declare(strict_types=1);

namespace Modules\Startups\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Startups\Enums\FinancialPeriodType;
use Modules\Startups\Enums\FinancialVisibility;

final class StartupFinancial extends Model
{
    protected $fillable = ['startup_project_id','period_type','period_start','period_end','currency','revenue','cost_of_goods_sold','gross_profit','operating_expenses','net_profit_loss','cash_balance','burn_rate','runway_months','cac','ltv','gross_margin','visibility','source','is_audited','notes'];
    protected $casts = ['period_type'=>FinancialPeriodType::class,'visibility'=>FinancialVisibility::class,'period_start'=>'date','period_end'=>'date','revenue'=>'decimal:2','cost_of_goods_sold'=>'decimal:2','gross_profit'=>'decimal:2','operating_expenses'=>'decimal:2','net_profit_loss'=>'decimal:2','cash_balance'=>'decimal:2','burn_rate'=>'decimal:2','cac'=>'decimal:2','ltv'=>'decimal:2','gross_margin'=>'decimal:2','is_audited'=>'boolean'];
    public function project(): BelongsTo { return $this->belongsTo(StartupProject::class, 'startup_project_id'); }
}
