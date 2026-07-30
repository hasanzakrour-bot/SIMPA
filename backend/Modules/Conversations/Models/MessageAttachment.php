<?php

declare(strict_types=1);
namespace Modules\Conversations\Models;
use Illuminate\Database\Eloquent\Model; use Illuminate\Database\Eloquent\Relations\BelongsTo;
final class MessageAttachment extends Model { protected $fillable=['message_id','disk','path','original_name','mime_type','size_bytes','sha256']; public function message(): BelongsTo{return $this->belongsTo(Message::class);} }
