<?php

declare(strict_types=1);

namespace Modules\InvestmentOffers\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class InvestmentOfferVersion extends Model
{
    public $timestamps = false;
    const UPDATED_AT = null;

    protected $fillable = [
        'investment_offer_id','created_by_user_id','version_number','amount','equity_percentage',
        'proposed_valuation','investment_type','payment_schedule','conditions','rights','board_seat',
        'voting_rights','protection_terms','exit_strategy','notes','attachment_disk','attachment_path','attachment_name','created_at',
    ];

    protected $casts = [
        'payment_schedule' => 'array',
        'rights' => 'array',
        'board_seat' => 'boolean',
        'voting_rights' => 'boolean',
        'amount' => 'decimal:2',
        'equity_percentage' => 'decimal:2',
        'proposed_valuation' => 'decimal:2',
        'created_at' => 'datetime',
    ];

    public function offer(): BelongsTo { return $this->belongsTo(InvestmentOffer::class, 'investment_offer_id'); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by_user_id'); }
}
