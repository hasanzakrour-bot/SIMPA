<?php

declare(strict_types=1);
namespace Modules\InvestmentOffers\Resources;
use Illuminate\Http\Request; use Illuminate\Http\Resources\Json\JsonResource;
final class InvestmentOfferResource extends JsonResource { public function toArray(Request $request): array{return ['id'=>$this->id,'status'=>$this->status->value,'startup_project_id'=>$this->startup_project_id,'investor_user_id'=>$this->investor_user_id,'current_version_number'=>$this->current_version_number,'currency'=>$this->currency,'expires_at'=>$this->expires_at?->toISOString(),'accepted_at'=>$this->accepted_at?->toISOString(),'project'=>$this->whenLoaded('project',fn()=>['id'=>$this->project->id,'name_ar'=>$this->project->name_ar,'name_en'=>$this->project->name_en]),'current_version'=>$this->whenLoaded('currentVersion',fn()=>new InvestmentOfferVersionResource($this->currentVersion)),'versions'=>InvestmentOfferVersionResource::collection($this->whenLoaded('versions')),'negotiation_thread_id'=>$this->negotiationThread?->id,'deal_id'=>$this->deal?->id,'created_at'=>$this->created_at?->toISOString()];} }
