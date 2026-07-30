<?php

declare(strict_types=1);
namespace Modules\Deals\Models;
use App\Models\User; use Illuminate\Database\Eloquent\Model; use Illuminate\Database\Eloquent\Relations\BelongsTo;
final class DealParticipant extends Model { protected $fillable=['deal_id','user_id','role','permissions']; protected $casts=['permissions'=>'array']; public function deal(): BelongsTo{return $this->belongsTo(Deal::class);} public function user(): BelongsTo{return $this->belongsTo(User::class);} }
