<?php

declare(strict_types=1);
namespace Modules\Deals\Models;
use App\Models\User; use Illuminate\Database\Eloquent\Model; use Illuminate\Database\Eloquent\Relations\BelongsTo; use Modules\Deals\Enums\DealPaymentStatus;
final class DealPayment extends Model { protected $fillable=['deal_id','recorded_by_user_id','amount','currency','status','reference','paid_at','notes']; protected $casts=['status'=>DealPaymentStatus::class,'amount'=>'decimal:2','paid_at'=>'datetime']; public function deal(): BelongsTo{return $this->belongsTo(Deal::class);} public function recorder(): BelongsTo{return $this->belongsTo(User::class,'recorded_by_user_id');} }
