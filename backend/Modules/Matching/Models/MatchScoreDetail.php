<?php

declare(strict_types=1);

namespace Modules\Matching\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Matching\Enums\MatchCriterion;
use Modules\Matching\Enums\MatchDetailStatus;

final class MatchScoreDetail extends Model
{
    protected $fillable = [
        'project_match_id', 'criterion_key', 'raw_score', 'weight',
        'weighted_score', 'status', 'explanation_ar', 'explanation_en', 'evidence',
    ];

    protected $casts = [
        'criterion_key' => MatchCriterion::class,
        'raw_score' => 'decimal:2',
        'weight' => 'decimal:2',
        'weighted_score' => 'decimal:4',
        'status' => MatchDetailStatus::class,
        'evidence' => 'array',
    ];

    public function match(): BelongsTo
    {
        return $this->belongsTo(ProjectMatch::class, 'project_match_id');
    }
}
