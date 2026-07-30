<?php

declare(strict_types=1);

namespace Modules\Categories\Services;

use Illuminate\Database\Eloquent\Collection;
use Modules\Categories\Models\StartupCategory;

final class CategoryQueryService
{
    /** @return Collection<int, StartupCategory> */
    public function activeTree(): Collection
    {
        return StartupCategory::query()
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->with(['children' => fn ($query) => $query
                ->where('is_active', true)
                ->orderBy('sort_order')])
            ->orderBy('sort_order')
            ->get();
    }
}
