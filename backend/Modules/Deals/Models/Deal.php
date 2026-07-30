<?php

declare(strict_types=1);

namespace Modules\Deals\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\DataRooms\Models\DataRoom;
use Modules\Deals\Enums\DealStatus;
use Modules\InvestmentOffers\Models\InvestmentOffer;
use Modules\Startups\Models\StartupProject;

final class Deal extends Model
{
    use SoftDeletes;
    protected $fillable = ['startup_project_id','investor_user_id','investment_offer_id','status','agreed_amount','agreed_equity_percentage','currency','opened_at','closed_at','cancelled_at'];
    protected $casts = ['status'=>DealStatus::class,'agreed_amount'=>'decimal:2','agreed_equity_percentage'=>'decimal:2','opened_at'=>'datetime','closed_at'=>'datetime','cancelled_at'=>'datetime'];
    public function project(): BelongsTo { return $this->belongsTo(StartupProject::class,'startup_project_id'); }
    public function investor(): BelongsTo { return $this->belongsTo(User::class,'investor_user_id'); }
    public function offer(): BelongsTo { return $this->belongsTo(InvestmentOffer::class,'investment_offer_id'); }
    public function stageHistories(): HasMany { return $this->hasMany(DealStageHistory::class)->orderByDesc('id'); }
    public function participants(): HasMany { return $this->hasMany(DealParticipant::class); }
    public function documents(): HasMany { return $this->hasMany(DealDocument::class); }
    public function payments(): HasMany { return $this->hasMany(DealPayment::class); }
    public function dataRoom(): HasOne { return $this->hasOne(DataRoom::class,'startup_project_id','startup_project_id'); }
}
