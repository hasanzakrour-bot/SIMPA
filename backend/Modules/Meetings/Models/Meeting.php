<?php

declare(strict_types=1);
namespace Modules\Meetings\Models;
use App\Models\User; use Illuminate\Database\Eloquent\Model; use Illuminate\Database\Eloquent\Relations\BelongsTo; use Illuminate\Database\Eloquent\Relations\HasMany; use Modules\Deals\Models\Deal; use Modules\Meetings\Enums\MeetingStatus; use Modules\Meetings\Enums\MeetingType; use Modules\Startups\Models\StartupProject;
final class Meeting extends Model { protected $fillable=['startup_project_id','deal_id','organized_by_user_id','type','status','scheduled_at','duration_minutes','meeting_url','location','agenda','summary','next_actions']; protected $casts=['type'=>MeetingType::class,'status'=>MeetingStatus::class,'scheduled_at'=>'datetime']; public function project(): BelongsTo{return $this->belongsTo(StartupProject::class,'startup_project_id');} public function deal(): BelongsTo{return $this->belongsTo(Deal::class);} public function organizer(): BelongsTo{return $this->belongsTo(User::class,'organized_by_user_id');} public function participants(): HasMany{return $this->hasMany(MeetingParticipant::class);} public function notes(): HasMany{return $this->hasMany(MeetingNote::class);} }
