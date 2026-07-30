<?php

declare(strict_types=1);
namespace Modules\Interests\Policies;
use App\Models\User; use Modules\Interests\Enums\InterestStatus; use Modules\Interests\Models\InvestmentInterest;
final class InvestmentInterestPolicy { private function admin(User $u): bool{return $u->hasAnyRole(['super_admin','reviewer']);} public function view(User $u,InvestmentInterest $i): bool{return $this->admin($u)||$u->id===$i->investor_user_id||$u->id===$i->project()->value('owner_user_id');} public function respond(User $u,InvestmentInterest $i): bool{return ($this->admin($u)||$u->id===$i->project()->value('owner_user_id'))&&in_array($i->status,[InterestStatus::PENDING,InterestStatus::VIEWED],true);} public function withdraw(User $u,InvestmentInterest $i): bool{return $u->id===$i->investor_user_id&&in_array($i->status,[InterestStatus::PENDING,InterestStatus::VIEWED],true);} }
