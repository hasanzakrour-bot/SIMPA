<?php

declare(strict_types=1);
namespace Modules\Negotiations\Policies;
use App\Models\User; use Modules\Negotiations\Models\NegotiationThread;
final class NegotiationThreadPolicy { public function view(User $u,NegotiationThread $t): bool{$o=$t->offer; return $u->hasAnyRole(['super_admin','reviewer'])||$u->id===$o->investor_user_id||$u->id===$o->project()->value('owner_user_id');} public function message(User $u,NegotiationThread $t): bool{return $this->view($u,$t);} }
