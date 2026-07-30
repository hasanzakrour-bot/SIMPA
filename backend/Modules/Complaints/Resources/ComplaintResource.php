<?php

declare(strict_types=1);
namespace Modules\Complaints\Resources;
use Illuminate\Http\Request; use Illuminate\Http\Resources\Json\JsonResource;
final class ComplaintResource extends JsonResource { public function toArray(Request $request): array{return ['id'=>$this->id,'reported_by_user_id'=>$this->reported_by_user_id,'reporter'=>$this->whenLoaded('reporter',fn()=>['id'=>$this->reporter->id,'name'=>$this->reporter->name,'email'=>$this->reporter->email]),'assigned_to_user_id'=>$this->assigned_to_user_id,'type'=>$this->type->value,'subject_type'=>$this->subject_type,'subject_id'=>$this->subject_id,'status'=>$this->status->value,'title'=>$this->title,'description'=>$this->description,'resolution'=>$this->resolution,'resolved_at'=>$this->resolved_at?->toISOString(),'created_at'=>$this->created_at?->toISOString()];} }
