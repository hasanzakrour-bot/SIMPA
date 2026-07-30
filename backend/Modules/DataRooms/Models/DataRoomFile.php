<?php

declare(strict_types=1);
namespace Modules\DataRooms\Models;
use App\Models\User; use Illuminate\Database\Eloquent\Model; use Illuminate\Database\Eloquent\Relations\BelongsTo; use Illuminate\Database\Eloquent\Relations\HasMany; use Illuminate\Database\Eloquent\SoftDeletes;
final class DataRoomFile extends Model { use SoftDeletes; protected $fillable=['data_room_folder_id','uploaded_by_user_id','disk','path','original_name','mime_type','size_bytes','sha256','version','download_allowed','nda_required']; protected $casts=['download_allowed'=>'boolean','nda_required'=>'boolean']; public function folder(): BelongsTo{return $this->belongsTo(DataRoomFolder::class,'data_room_folder_id');} public function uploader(): BelongsTo{return $this->belongsTo(User::class,'uploaded_by_user_id');} public function activities(): HasMany{return $this->hasMany(DataRoomFileActivity::class);} }
