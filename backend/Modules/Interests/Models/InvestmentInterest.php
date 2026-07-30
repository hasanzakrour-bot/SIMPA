<?php

declare(strict_types=1);

namespace Modules\Interests\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Interests\Enums\InterestStatus;
use Modules\InvestmentOffers\Models\InvestmentOffer;
use Modules\Matching\Models\ProjectMatch;
use Modules\Startups\Models\StartupProject;

final class InvestmentInterest extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'investor_user_id','startup_project_id','project_match_id','status','intro_message',
        'interest_reason','proposed_amount','currency','proposed_equity_percentage','support_types',
        'meeting_requested','documents_requested','expires_at','viewed_at','responded_at',
    ];

    protected $casts = [
        'status' => InterestStatus::class,
        'support_types' => 'array',
        'meeting_requested' => 'boolean',
        'documents_requested' => 'boolean',
        'proposed_amount' => 'decimal:2',
        'proposed_equity_percentage' => 'decimal:2',
        'expires_at' => 'datetime',
        'viewed_at' => 'datetime',
        'responded_at' => 'datetime',
    ];

    public function investor(): BelongsTo { return $this->belongsTo(User::class, 'investor_user_id'); }
    public function project(): BelongsTo { return $this->belongsTo(StartupProject::class, 'startup_project_id'); }
    public function projectMatch(): BelongsTo { return $this->belongsTo(ProjectMatch::class); }
    public function offers(): HasMany { return $this->hasMany(InvestmentOffer::class); }
}
