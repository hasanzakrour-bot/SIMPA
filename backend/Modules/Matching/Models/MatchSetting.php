<?php

declare(strict_types=1);

namespace Modules\Matching\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Matching\Enums\MatchCriterion;

final class MatchSetting extends Model
{
    protected $fillable = [
        'key', 'label_ar', 'label_en', 'weight', 'is_enabled',
        'sort_order', 'configuration', 'updated_by',
    ];

    protected $casts = [
        'key' => MatchCriterion::class,
        'weight' => 'decimal:2',
        'is_enabled' => 'boolean',
        'sort_order' => 'integer',
        'configuration' => 'array',
    ];

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
