<?php

declare(strict_types=1);

namespace Modules\InvestmentOffers\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Deals\Models\Deal;
use Modules\Interests\Models\InvestmentInterest;
use Modules\InvestmentOffers\Enums\OfferStatus;
use Modules\Negotiations\Models\NegotiationThread;
use Modules\Startups\Models\StartupProject;

final class InvestmentOffer extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'investment_interest_id','startup_project_id','investor_user_id','current_version_number',
        'status','currency','expires_at','accepted_at','rejected_at',
    ];

    protected $casts = [
        'status' => OfferStatus::class,
        'expires_at' => 'datetime',
        'accepted_at' => 'datetime',
        'rejected_at' => 'datetime',
    ];

    public function interest(): BelongsTo { return $this->belongsTo(InvestmentInterest::class, 'investment_interest_id'); }
    public function project(): BelongsTo { return $this->belongsTo(StartupProject::class, 'startup_project_id'); }
    public function investor(): BelongsTo { return $this->belongsTo(User::class, 'investor_user_id'); }
    public function versions(): HasMany { return $this->hasMany(InvestmentOfferVersion::class)->orderByDesc('version_number'); }
    public function currentVersion(): HasOne { return $this->hasOne(InvestmentOfferVersion::class)->ofMany('version_number', 'max'); }
    public function negotiationThread(): HasOne { return $this->hasOne(NegotiationThread::class); }
    public function deal(): HasOne { return $this->hasOne(Deal::class); }
}
