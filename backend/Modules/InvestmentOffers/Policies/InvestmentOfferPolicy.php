<?php

declare(strict_types=1);
namespace Modules\InvestmentOffers\Policies;
use App\Models\User; use Modules\InvestmentOffers\Enums\OfferStatus; use Modules\InvestmentOffers\Models\InvestmentOffer;
final class InvestmentOfferPolicy { private function admin(User $u): bool{return $u->hasAnyRole(['super_admin','reviewer']);} private function owner(User $u,InvestmentOffer $o): bool{return $u->id===$o->project()->value('owner_user_id');} public function view(User $u,InvestmentOffer $o): bool{return $this->admin($u)||$u->id===$o->investor_user_id||$this->owner($u,$o);} public function counter(User $u,InvestmentOffer $o): bool{return $this->view($u,$o)&&in_array($o->status,[OfferStatus::SUBMITTED,OfferStatus::UNDER_NEGOTIATION],true);} public function respond(User $u,InvestmentOffer $o): bool{return $this->view($u,$o)&&in_array($o->status,[OfferStatus::SUBMITTED,OfferStatus::UNDER_NEGOTIATION],true);} }
