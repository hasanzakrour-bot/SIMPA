<?php

declare(strict_types=1);
namespace Modules\DataRooms\Models;
use App\Models\User; use Illuminate\Database\Eloquent\Model; use Illuminate\Database\Eloquent\Relations\BelongsTo; use Illuminate\Database\Eloquent\Relations\HasMany; use Modules\Startups\Models\StartupProject;
final class DataRoom extends Model { protected $fillable=['startup_project_id','owner_user_id','is_active']; protected $casts=['is_active'=>'boolean']; public function project(): BelongsTo{return $this->belongsTo(StartupProject::class,'startup_project_id');} public function owner(): BelongsTo{return $this->belongsTo(User::class,'owner_user_id');} public function folders(): HasMany{return $this->hasMany(DataRoomFolder::class)->whereNull('parent_id')->orderBy('sort_order');} public function accessRequests(): HasMany{return $this->hasMany(DataRoomAccessRequest::class);} public function permissions(): HasMany{return $this->hasMany(DataRoomPermission::class);} }
