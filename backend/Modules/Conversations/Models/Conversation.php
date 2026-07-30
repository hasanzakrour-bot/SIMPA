<?php

declare(strict_types=1);
namespace Modules\Conversations\Models;
use Illuminate\Database\Eloquent\Model; use Illuminate\Database\Eloquent\Relations\BelongsTo; use Illuminate\Database\Eloquent\Relations\HasMany; use Modules\Conversations\Enums\ConversationStatus; use Modules\Deals\Models\Deal; use Modules\Startups\Models\StartupProject;
final class Conversation extends Model { protected $fillable=['startup_project_id','deal_id','status','last_message_at']; protected $casts=['status'=>ConversationStatus::class,'last_message_at'=>'datetime']; public function project(): BelongsTo{return $this->belongsTo(StartupProject::class,'startup_project_id');} public function deal(): BelongsTo{return $this->belongsTo(Deal::class);} public function participants(): HasMany{return $this->hasMany(ConversationParticipant::class);} public function messages(): HasMany{return $this->hasMany(Message::class)->orderBy('id');} }
