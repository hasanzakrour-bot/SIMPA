<?php

declare(strict_types=1);

namespace Modules\Verification\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class VerificationDocumentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'verification_id' => $this->verification_id,
            'document_type' => $this->document_type->value,
            'original_name' => $this->original_name,
            'mime_type' => $this->mime_type,
            'size_bytes' => $this->size_bytes,
            'version' => $this->version,
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
