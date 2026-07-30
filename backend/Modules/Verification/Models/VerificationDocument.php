<?php

declare(strict_types=1);

namespace Modules\Verification\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Verification\Enums\VerificationDocumentType;

final class VerificationDocument extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'verification_id', 'user_id', 'document_type', 'original_name',
        'stored_name', 'disk', 'path', 'mime_type', 'size_bytes',
        'checksum_sha256', 'version',
    ];

    protected $casts = [
        'document_type' => VerificationDocumentType::class,
        'size_bytes' => 'integer',
        'version' => 'integer',
    ];

    public function verification(): BelongsTo
    {
        return $this->belongsTo(IdentityVerification::class, 'verification_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
