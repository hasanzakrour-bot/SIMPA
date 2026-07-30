<?php

declare(strict_types=1);
namespace Modules\Deals\Policies;
use App\Models\User; use Modules\Deals\Models\Deal;
final class DealPolicy { private function participant(User $u,Deal $d): bool{return $u->id===$d->investor_user_id||$u->id===$d->project()->value('owner_user_id')||$d->participants()->where('user_id',$u->id)->exists();} public function view(User $u,Deal $d): bool{return $u->hasAnyRole(['super_admin','reviewer'])||$this->participant($u,$d);} public function update(User $u,Deal $d): bool{return $u->hasRole('super_admin')||$this->participant($u,$d);} }
