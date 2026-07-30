<?php

declare(strict_types=1);

namespace Modules\Profiles\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Profiles\Enums\WorkingCommitment;

final class StartupOwnerProfile extends Model
{
    protected $fillable = [
        'user_id', 'working_commitment', 'commitment_percentage', 'can_relocate',
        'skills', 'previous_projects', 'previous_companies', 'completion_percentage',
    ];

    protected $casts = [
        'working_commitment' => WorkingCommitment::class,
        'commitment_percentage' => 'integer',
        'can_relocate' => 'boolean',
        'skills' => 'array',
        'previous_projects' => 'array',
        'previous_companies' => 'array',
        'completion_percentage' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
