<?php

declare(strict_types=1);
namespace Modules\DataRooms\Models;
use Illuminate\Database\Eloquent\Model; use Illuminate\Database\Eloquent\Relations\BelongsTo; use Illuminate\Database\Eloquent\Relations\HasMany;
final class DataRoomFolder extends Model { protected $fillable=['data_room_id','parent_id','name','sort_order']; public function room(): BelongsTo{return $this->belongsTo(DataRoom::class,'data_room_id');} public function parent(): BelongsTo{return $this->belongsTo(self::class,'parent_id');} public function children(): HasMany{return $this->hasMany(self::class,'parent_id')->orderBy('sort_order');} public function files(): HasMany{return $this->hasMany(DataRoomFile::class)->orderByDesc('id');} }
