<?php

declare(strict_types=1);

namespace Modules\Startups\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

final class StartupTag extends Model
{
    protected $fillable = ['name', 'slug'];

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(
            StartupProject::class,
            'startup_project_tags',
            'startup_tag_id',
            'startup_project_id'
        )->withTimestamps();
    }
}
