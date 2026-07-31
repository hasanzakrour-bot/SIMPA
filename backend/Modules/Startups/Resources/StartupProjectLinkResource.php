<?php

declare(strict_types=1);

namespace Modules\Startups\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class StartupProjectLinkResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return ['id' => $this->id, 'type' => $this->type, 'title' => $this->title, 'url' => $this->url, 'is_public' => (bool) $this->is_public, 'sort_order' => $this->sort_order];
    }
}
