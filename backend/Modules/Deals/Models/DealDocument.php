<?php

declare(strict_types=1);
namespace Modules\Deals\Models;
use App\Models\User; use Illuminate\Database\Eloquent\Model; use Illuminate\Database\Eloquent\Relations\BelongsTo; use Modules\Deals\Enums\DealDocumentType;
final class DealDocument extends Model { protected $fillable=['deal_id','uploaded_by_user_id','type','disk','path','original_name','mime_type','size_bytes','sha256','signed_at']; protected $casts=['type'=>DealDocumentType::class,'signed_at'=>'datetime']; public function deal(): BelongsTo{return $this->belongsTo(Deal::class);} public function uploader(): BelongsTo{return $this->belongsTo(User::class,'uploaded_by_user_id');} }
