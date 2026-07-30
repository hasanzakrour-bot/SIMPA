<?php

declare(strict_types=1);
namespace Modules\Conversations\Models;
use App\Models\User; use Illuminate\Database\Eloquent\Model; use Illuminate\Database\Eloquent\Relations\BelongsTo;
final class ConversationParticipant extends Model { protected $fillable=['conversation_id','user_id','last_read_at','archived_at','blocked_at']; protected $casts=['last_read_at'=>'datetime','archived_at'=>'datetime','blocked_at'=>'datetime']; public function conversation(): BelongsTo{return $this->belongsTo(Conversation::class);} public function user(): BelongsTo{return $this->belongsTo(User::class);} }
