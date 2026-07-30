<?php

declare(strict_types=1);
namespace Modules\InvestmentOffers\Requests;
use Illuminate\Foundation\Http\FormRequest;
class StoreOfferRequest extends FormRequest {
 public function authorize(): bool{return true;}
 public function rules(): array{return [
  'amount'=>['required','numeric','min:0.01'], 'currency'=>['required','string','size:3'], 'equity_percentage'=>['required','numeric','between:0.01,100'],
  'proposed_valuation'=>['nullable','numeric','min:0'], 'investment_type'=>['required','string','max:48'], 'payment_schedule'=>['nullable','array'],
  'conditions'=>['nullable','string','max:10000'], 'rights'=>['nullable','array'], 'board_seat'=>['sometimes','boolean'], 'voting_rights'=>['sometimes','boolean'],
  'protection_terms'=>['nullable','string','max:10000'], 'exit_strategy'=>['nullable','string','max:64'], 'notes'=>['nullable','string','max:10000'],
  'expires_at'=>['nullable','date','after:today'], 'attachment'=>['nullable','file','mimes:pdf,doc,docx','max:10240'],
 ];}
}
