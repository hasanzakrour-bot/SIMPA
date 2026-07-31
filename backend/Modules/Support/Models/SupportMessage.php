<?php

declare(strict_types=1);

namespace Modules\Support\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class SupportMessage extends Model
{
    protected $fillable = ['support_ticket_id', 'sender_user_id', 'body', 'is_internal', 'metadata'];
    protected $casts = ['is_internal' => 'boolean', 'metadata' => 'array'];
    public function ticket(): BelongsTo { return $this->belongsTo(SupportTicket::class, 'support_ticket_id'); }
    public function sender(): BelongsTo { return $this->belongsTo(User::class, 'sender_user_id'); }
}
