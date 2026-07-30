<?php

declare(strict_types=1);

namespace Modules\Startups\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class StartupMilestone extends Model
{
    protected $fillable = [
        'startup_project_id', 'title', 'description', 'target_date',
        'completed_at', 'is_completed', 'sort_order',
    ];

    protected $casts = [
        'target_date' => 'date',
        'completed_at' => 'date',
        'is_completed' => 'boolean',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(StartupProject::class, 'startup_project_id');
    }
}
