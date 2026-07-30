<?php

declare(strict_types=1);

namespace Modules\Startups\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Startups\Enums\StartupStatus;

final class StartupStatusHistory extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'startup_project_id', 'actor_user_id', 'from_status', 'to_status',
        'reason', 'metadata', 'created_at',
    ];

    protected $casts = [
        'from_status' => StartupStatus::class,
        'to_status' => StartupStatus::class,
        'metadata' => 'encrypted:array',
        'created_at' => 'datetime',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(StartupProject::class, 'startup_project_id');
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_user_id');
    }
}
