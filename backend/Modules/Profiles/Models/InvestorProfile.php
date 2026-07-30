<?php

declare(strict_types=1);

namespace Modules\Profiles\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Profiles\Enums\InvestorType;

final class InvestorProfile extends Model
{
    protected $fillable = [
        'user_id', 'investor_type', 'investor_bio', 'investment_years_experience',
        'expertise_areas', 'languages', 'total_investment_capacity',
        'capacity_currency', 'represents_organization', 'completion_percentage',
    ];

    protected $casts = [
        'investor_type' => InvestorType::class,
        'investment_years_experience' => 'integer',
        'expertise_areas' => 'array',
        'languages' => 'array',
        'total_investment_capacity' => 'decimal:2',
        'represents_organization' => 'boolean',
        'completion_percentage' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
