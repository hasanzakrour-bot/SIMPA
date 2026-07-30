<?php

declare(strict_types=1);

namespace Modules\Verification\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Verification\Enums\VerificationStatus;
use Modules\Verification\Enums\VerificationType;

final class IdentityVerification extends Model
{
    protected $fillable = [
        'user_id', 'type', 'status', 'reviewer_id', 'requested_changes',
        'rejection_reason', 'metadata', 'submitted_at', 'reviewed_at', 'expires_at',
    ];

    protected $casts = [
        'type' => VerificationType::class,
        'status' => VerificationStatus::class,
        // The backing database column must be TEXT/LONGTEXT because ciphertext
        // is stored, not queryable JSON.
        'metadata' => 'encrypted:array',
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(VerificationDocument::class, 'verification_id');
    }
}
