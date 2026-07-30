<?php

declare(strict_types=1);
namespace Modules\Negotiations\Resources;
use Illuminate\Http\Request; use Illuminate\Http\Resources\Json\JsonResource;
final class NegotiationThreadResource extends JsonResource { public function toArray(Request $request): array{return ['id'=>$this->id,'investment_offer_id'=>$this->investment_offer_id,'status'=>$this->status->value,'waiting_for_user_id'=>$this->waiting_for_user_id,'messages'=>$this->whenLoaded('messages',fn()=> $this->messages->map(fn($m)=>['id'=>$m->id,'sender_user_id'=>$m->sender_user_id,'offer_version_id'=>$m->offer_version_id,'type'=>$m->type->value,'body'=>$m->body,'created_at'=>$m->created_at?->toISOString()]))];} }
