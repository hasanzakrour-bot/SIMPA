<?php

declare(strict_types=1);
namespace Modules\Complaints\Models;
use App\Models\User; use Illuminate\Database\Eloquent\Model; use Illuminate\Database\Eloquent\Relations\BelongsTo; use Modules\Complaints\Enums\ComplaintStatus; use Modules\Complaints\Enums\ComplaintType;
final class Complaint extends Model { protected $fillable=['reported_by_user_id','assigned_to_user_id','type','subject_type','subject_id','status','title','description','resolution','resolved_at']; protected $casts=['type'=>ComplaintType::class,'status'=>ComplaintStatus::class,'resolved_at'=>'datetime']; public function reporter(): BelongsTo{return $this->belongsTo(User::class,'reported_by_user_id');} public function assignee(): BelongsTo{return $this->belongsTo(User::class,'assigned_to_user_id');} }
