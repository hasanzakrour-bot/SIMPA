<?php

declare(strict_types=1);
namespace Modules\DataRooms\Models;
use App\Models\User; use Illuminate\Database\Eloquent\Model; use Illuminate\Database\Eloquent\Relations\BelongsTo; use Modules\DataRooms\Enums\DataRoomAccessStatus;
final class DataRoomAccessRequest extends Model { protected $fillable=['data_room_id','investor_user_id','status','message','reviewed_by_user_id','reviewed_at','expires_at']; protected $casts=['status'=>DataRoomAccessStatus::class,'reviewed_at'=>'datetime','expires_at'=>'datetime']; public function room(): BelongsTo{return $this->belongsTo(DataRoom::class,'data_room_id');} public function investor(): BelongsTo{return $this->belongsTo(User::class,'investor_user_id');} public function reviewer(): BelongsTo{return $this->belongsTo(User::class,'reviewed_by_user_id');} }
