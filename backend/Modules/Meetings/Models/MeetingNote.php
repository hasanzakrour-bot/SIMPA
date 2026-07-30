<?php

declare(strict_types=1);
namespace Modules\Meetings\Models;
use App\Models\User; use Illuminate\Database\Eloquent\Model; use Illuminate\Database\Eloquent\Relations\BelongsTo;
final class MeetingNote extends Model { protected $fillable=['meeting_id','user_id','body','is_private']; protected $casts=['is_private'=>'boolean']; public function meeting(): BelongsTo{return $this->belongsTo(Meeting::class);} public function user(): BelongsTo{return $this->belongsTo(User::class);} }
