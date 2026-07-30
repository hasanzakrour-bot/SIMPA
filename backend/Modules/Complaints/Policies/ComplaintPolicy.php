<?php

declare(strict_types=1);
namespace Modules\Complaints\Policies;
use App\Models\User; use Modules\Complaints\Models\Complaint;
final class ComplaintPolicy { public function view(User $u,Complaint $c): bool{return $u->id===$c->reported_by_user_id||$u->hasAnyRole(['super_admin','reviewer']);} public function review(User $u,Complaint $c): bool{return $u->hasAnyRole(['super_admin','reviewer'])||$u->can('reports.manage');} }
