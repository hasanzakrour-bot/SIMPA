<?php

declare(strict_types=1);

namespace Modules\Startups\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class StartupProjectLink extends Model
{
    protected $fillable = ['startup_project_id', 'type', 'title', 'url', 'is_public', 'sort_order'];
    protected $casts = ['is_public' => 'boolean', 'sort_order' => 'integer'];
    public function project(): BelongsTo { return $this->belongsTo(StartupProject::class, 'startup_project_id'); }
}
