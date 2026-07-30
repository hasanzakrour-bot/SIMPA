<?php

declare(strict_types=1);
namespace Modules\DataRooms\Models;
use App\Models\User; use Illuminate\Database\Eloquent\Model; use Illuminate\Database\Eloquent\Relations\BelongsTo; use Modules\DataRooms\Enums\DataRoomFileActivityType;
final class DataRoomFileActivity extends Model { public $timestamps=false; protected $fillable=['data_room_file_id','user_id','activity_type','ip_address','created_at']; protected $casts=['activity_type'=>DataRoomFileActivityType::class,'created_at'=>'datetime']; public function file(): BelongsTo{return $this->belongsTo(DataRoomFile::class,'data_room_file_id');} public function user(): BelongsTo{return $this->belongsTo(User::class);} }
