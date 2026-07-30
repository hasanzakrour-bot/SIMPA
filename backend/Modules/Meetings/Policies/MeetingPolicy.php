<?php

declare(strict_types=1);
namespace Modules\Meetings\Policies;
use App\Models\User; use Modules\Meetings\Models\Meeting;
final class MeetingPolicy { public function view(User $u,Meeting $m): bool{return $u->hasAnyRole(['super_admin','reviewer'])||$u->id===$m->organized_by_user_id||$m->participants()->where('user_id',$u->id)->exists();} public function update(User $u,Meeting $m): bool{return $u->hasRole('super_admin')||$u->id===$m->organized_by_user_id;} public function respond(User $u,Meeting $m): bool{return $m->participants()->where('user_id',$u->id)->exists();} }
