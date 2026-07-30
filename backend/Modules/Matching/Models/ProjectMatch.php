<?php

declare(strict_types=1);

namespace Modules\Matching\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\InvestmentPreferences\Models\InvestorPreference;
use Modules\Matching\Enums\MatchAlgorithm;
use Modules\Startups\Models\StartupProject;

final class ProjectMatch extends Model
{
    protected $fillable = [
        'startup_project_id', 'investor_user_id', 'investor_preference_id',
        'score', 'is_eligible', 'has_exclusions', 'exclusion_reasons',
        'strengths', 'weaknesses', 'suggestions', 'algorithm_version',
        'calculated_at', 'expires_at',
    ];

    protected $casts = [
        'score' => 'decimal:2',
        'is_eligible' => 'boolean',
        'has_exclusions' => 'boolean',
        'exclusion_reasons' => 'array',
        'strengths' => 'array',
        'weaknesses' => 'array',
        'suggestions' => 'array',
        'algorithm_version' => MatchAlgorithm::class,
        'calculated_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(StartupProject::class, 'startup_project_id');
    }

    public function investor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'investor_user_id');
    }

    public function preference(): BelongsTo
    {
        return $this->belongsTo(InvestorPreference::class, 'investor_preference_id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(MatchScoreDetail::class)->orderBy('id');
    }
}
