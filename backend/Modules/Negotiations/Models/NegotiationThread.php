<?php

declare(strict_types=1);

namespace Modules\Negotiations\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\InvestmentOffers\Models\InvestmentOffer;
use Modules\Negotiations\Enums\NegotiationStatus;

final class NegotiationThread extends Model
{
    protected $fillable = ['investment_offer_id','status','waiting_for_user_id'];
    protected $casts = ['status' => NegotiationStatus::class];
    public function offer(): BelongsTo { return $this->belongsTo(InvestmentOffer::class, 'investment_offer_id'); }
    public function waitingFor(): BelongsTo { return $this->belongsTo(User::class, 'waiting_for_user_id'); }
    public function messages(): HasMany { return $this->hasMany(NegotiationMessage::class)->orderBy('id'); }
}
