<?php

declare(strict_types=1);

namespace Modules\Categories\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Categories\Database\Factories\StartupCategoryFactory;
use Modules\Startups\Models\StartupProject;

final class StartupCategory extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'parent_id', 'name_ar', 'name_en', 'slug', 'description_ar',
        'description_en', 'icon', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function newFactory(): StartupCategoryFactory
    {
        return StartupCategoryFactory::new();
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order');
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(
            StartupProject::class,
            'startup_project_categories',
            'startup_category_id',
            'startup_project_id'
        )->withTimestamps();
    }
}
