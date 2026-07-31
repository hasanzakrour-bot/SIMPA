<?php

declare(strict_types=1);

namespace Modules\Support\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Support\Enums\SupportTicketCategory;
use Modules\Support\Enums\SupportTicketPriority;
use Modules\Support\Enums\SupportTicketStatus;

final class SupportTicket extends Model
{
    protected $fillable = [
        'requester_user_id', 'assigned_to_user_id', 'reference', 'category', 'priority',
        'status', 'subject', 'last_message_at', 'resolved_at', 'closed_at',
    ];

    protected $casts = [
        'category' => SupportTicketCategory::class,
        'priority' => SupportTicketPriority::class,
        'status' => SupportTicketStatus::class,
        'last_message_at' => 'datetime',
        'resolved_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function requester(): BelongsTo { return $this->belongsTo(User::class, 'requester_user_id'); }
    public function assignee(): BelongsTo { return $this->belongsTo(User::class, 'assigned_to_user_id'); }
    public function messages(): HasMany { return $this->hasMany(SupportMessage::class)->orderBy('id'); }
}
