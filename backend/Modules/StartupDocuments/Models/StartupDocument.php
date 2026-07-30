<?php

declare(strict_types=1);

namespace Modules\StartupDocuments\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\StartupDocuments\Enums\DocumentPrivacyLevel;
use Modules\StartupDocuments\Enums\StartupDocumentType;
use Modules\Startups\Models\StartupProject;

final class StartupDocument extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'startup_project_id', 'uploader_user_id', 'type', 'name', 'original_name',
        'description', 'disk', 'path', 'mime_type', 'size_bytes', 'privacy_level',
        'requires_nda', 'is_downloadable', 'version', 'checksum_sha256',
    ];

    protected $hidden = ['disk', 'path', 'checksum_sha256'];

    protected $casts = [
        'type' => StartupDocumentType::class,
        'privacy_level' => DocumentPrivacyLevel::class,
        'requires_nda' => 'boolean',
        'is_downloadable' => 'boolean',
        'size_bytes' => 'integer',
        'version' => 'integer',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(StartupProject::class, 'startup_project_id');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploader_user_id');
    }
}
