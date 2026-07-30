<?php

declare(strict_types=1);
namespace Modules\Deals\Models;
use App\Models\User; use Illuminate\Database\Eloquent\Model; use Illuminate\Database\Eloquent\Relations\BelongsTo;
final class DealStageHistory extends Model { public $timestamps=false; protected $fillable=['deal_id','changed_by_user_id','from_status','to_status','notes','created_at']; protected $casts=['created_at'=>'datetime']; public function deal(): BelongsTo{return $this->belongsTo(Deal::class);} public function actor(): BelongsTo{return $this->belongsTo(User::class,'changed_by_user_id');} }
