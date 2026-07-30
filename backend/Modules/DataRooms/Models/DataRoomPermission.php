<?php

declare(strict_types=1);
namespace Modules\DataRooms\Models;
use App\Models\User; use Illuminate\Database\Eloquent\Model; use Illuminate\Database\Eloquent\Relations\BelongsTo;
final class DataRoomPermission extends Model { protected $fillable=['data_room_id','user_id','can_view','can_download','expires_at','granted_by_user_id']; protected $casts=['can_view'=>'boolean','can_download'=>'boolean','expires_at'=>'datetime']; public function room(): BelongsTo{return $this->belongsTo(DataRoom::class,'data_room_id');} public function user(): BelongsTo{return $this->belongsTo(User::class);} public function granter(): BelongsTo{return $this->belongsTo(User::class,'granted_by_user_id');} }
