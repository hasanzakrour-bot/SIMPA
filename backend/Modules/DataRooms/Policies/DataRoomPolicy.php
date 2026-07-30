<?php

declare(strict_types=1);
namespace Modules\DataRooms\Policies;
use App\Models\User; use Modules\DataRooms\Models\DataRoom;
final class DataRoomPolicy { public function view(User $u,DataRoom $r): bool{return $u->hasAnyRole(['super_admin','reviewer'])||$u->id===$r->owner_user_id||$r->permissions()->where('user_id',$u->id)->where('can_view',true)->where(fn($q)=>$q->whereNull('expires_at')->orWhere('expires_at','>',now()))->exists();} public function manage(User $u,DataRoom $r): bool{return $u->hasRole('super_admin')||$u->id===$r->owner_user_id;} }
