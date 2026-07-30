<?php

declare(strict_types=1);
namespace Modules\InvestmentOffers\Resources;
use Illuminate\Http\Request; use Illuminate\Http\Resources\Json\JsonResource;
final class InvestmentOfferVersionResource extends JsonResource { public function toArray(Request $request): array{return ['id'=>$this->id,'version_number'=>$this->version_number,'created_by_user_id'=>$this->created_by_user_id,'amount'=>$this->amount,'equity_percentage'=>$this->equity_percentage,'proposed_valuation'=>$this->proposed_valuation,'investment_type'=>$this->investment_type,'payment_schedule'=>$this->payment_schedule,'conditions'=>$this->conditions,'rights'=>$this->rights,'board_seat'=>$this->board_seat,'voting_rights'=>$this->voting_rights,'protection_terms'=>$this->protection_terms,'exit_strategy'=>$this->exit_strategy,'notes'=>$this->notes,'created_at'=>$this->created_at?->toISOString()];} }
