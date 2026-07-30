<?php

declare(strict_types=1);
namespace Modules\Interests\Requests;
use Illuminate\Foundation\Http\FormRequest;
final class StoreInterestRequest extends FormRequest {
 public function authorize(): bool { return $this->user()?->hasRole('investor') === true; }
 public function rules(): array { return [
  'intro_message'=>['nullable','string','max:3000'], 'interest_reason'=>['nullable','string','max:3000'],
  'proposed_amount'=>['nullable','numeric','min:0.01'], 'currency'=>['nullable','string','size:3'],
  'proposed_equity_percentage'=>['nullable','numeric','between:0.01,100'], 'support_types'=>['nullable','array','max:12'],
  'support_types.*'=>['string','max:80'], 'meeting_requested'=>['sometimes','boolean'], 'documents_requested'=>['sometimes','boolean'],
  'expires_at'=>['nullable','date','after:today'], 'project_match_id'=>['nullable','integer','exists:project_matches,id'],
 ]; }
}
