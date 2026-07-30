<?php

declare(strict_types=1);

namespace Modules\Startups\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Startups\Enums\OwnershipHolderType;

final class StartupOwnership extends Model
{
    protected $fillable = ['startup_project_id','holder_user_id','holder_name','holder_type','ownership_percentage','shares_count','share_class','has_voting_rights','has_board_seat','acquired_at','notes'];
    protected $casts = ['holder_type'=>OwnershipHolderType::class,'ownership_percentage'=>'decimal:4','has_voting_rights'=>'boolean','has_board_seat'=>'boolean','acquired_at'=>'date'];
    public function project(): BelongsTo { return $this->belongsTo(StartupProject::class, 'startup_project_id'); }
    public function holderUser(): BelongsTo { return $this->belongsTo(User::class, 'holder_user_id'); }
}
