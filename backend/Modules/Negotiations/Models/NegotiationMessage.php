<?php

declare(strict_types=1);

namespace Modules\Negotiations\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\InvestmentOffers\Models\InvestmentOfferVersion;
use Modules\Negotiations\Enums\NegotiationMessageType;

final class NegotiationMessage extends Model
{
    protected $fillable = ['negotiation_thread_id','sender_user_id','offer_version_id','type','body','metadata'];
    protected $casts = ['type' => NegotiationMessageType::class, 'metadata' => 'array'];
    public function thread(): BelongsTo { return $this->belongsTo(NegotiationThread::class, 'negotiation_thread_id'); }
    public function sender(): BelongsTo { return $this->belongsTo(User::class, 'sender_user_id'); }
    public function offerVersion(): BelongsTo { return $this->belongsTo(InvestmentOfferVersion::class, 'offer_version_id'); }
}
