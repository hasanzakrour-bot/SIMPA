<?php

declare(strict_types=1);
namespace Modules\Interests\Resources;
use Illuminate\Http\Request; use Illuminate\Http\Resources\Json\JsonResource;
final class InvestmentInterestResource extends JsonResource { public function toArray(Request $request): array { return [
 'id'=>$this->id,'status'=>$this->status->value,'startup_project_id'=>$this->startup_project_id,'project'=>$this->whenLoaded('project',fn()=>['id'=>$this->project->id,'name_ar'=>$this->project->name_ar,'name_en'=>$this->project->name_en]),
 'investor'=>$this->when($request->user()?->id===$this->investor_user_id || $request->user()?->hasAnyRole(['super_admin','reviewer']) || $request->user()?->id===$this->project?->owner_user_id, fn()=>['id'=>$this->investor?->id,'name'=>$this->investor?->name]),
 'intro_message'=>$this->intro_message,'interest_reason'=>$this->interest_reason,'proposed_amount'=>$this->proposed_amount,'currency'=>$this->currency,
 'proposed_equity_percentage'=>$this->proposed_equity_percentage,'support_types'=>$this->support_types,'meeting_requested'=>$this->meeting_requested,
 'documents_requested'=>$this->documents_requested,'expires_at'=>$this->expires_at?->toISOString(),'created_at'=>$this->created_at?->toISOString(),
 ]; } }
