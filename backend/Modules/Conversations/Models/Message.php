<?php

declare(strict_types=1);
namespace Modules\Conversations\Models;
use App\Models\User; use Illuminate\Database\Eloquent\Model; use Illuminate\Database\Eloquent\Relations\BelongsTo; use Illuminate\Database\Eloquent\Relations\HasMany; use Modules\Conversations\Enums\MessageType;
final class Message extends Model { protected $fillable=['conversation_id','sender_user_id','type','body','edited_at','deleted_at']; protected $casts=['type'=>MessageType::class,'edited_at'=>'datetime','deleted_at'=>'datetime']; public function conversation(): BelongsTo{return $this->belongsTo(Conversation::class);} public function sender(): BelongsTo{return $this->belongsTo(User::class,'sender_user_id');} public function attachments(): HasMany{return $this->hasMany(MessageAttachment::class);} }
