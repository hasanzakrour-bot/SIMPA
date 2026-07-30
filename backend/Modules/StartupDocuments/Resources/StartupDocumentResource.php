<?php

declare(strict_types=1);

namespace Modules\StartupDocuments\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class StartupDocumentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'project_id' => $this->startup_project_id,
            'type' => $this->type->value,
            'name' => $this->name,
            'original_name' => $this->original_name,
            'description' => $this->description,
            'mime_type' => $this->mime_type,
            'size_bytes' => $this->size_bytes,
            'privacy_level' => $this->privacy_level->value,
            'requires_nda' => $this->requires_nda,
            'is_downloadable' => $this->is_downloadable,
            'version' => $this->version,
            'uploaded_at' => $this->created_at?->toISOString(),
            'download_url' => $this->when(
                $request->user()?->can('download', $this->resource) === true,
                route('api.v1.startups.documents.download', $this->id)
            ),
        ];
    }
}
