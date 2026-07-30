<?php

declare(strict_types=1);
namespace Modules\Conversations\Resources;
use Illuminate\Http\Request; use Illuminate\Http\Resources\Json\JsonResource;
final class ConversationResource extends JsonResource { public function toArray(Request $request): array{return ['id'=>$this->id,'startup_project_id'=>$this->startup_project_id,'deal_id'=>$this->deal_id,'status'=>$this->status->value,'last_message_at'=>$this->last_message_at?->toISOString(),'participants'=>$this->whenLoaded('participants',fn()=> $this->participants->map(fn($p)=>['user_id'=>$p->user_id,'name'=>$p->user?->name,'last_read_at'=>$p->last_read_at?->toISOString()])), 'messages'=>$this->whenLoaded('messages',fn()=> $this->messages->map(fn($m)=>['id'=>$m->id,'sender_user_id'=>$m->sender_user_id,'sender_name'=>$m->sender?->name,'type'=>$m->type->value,'body'=>$m->body,'attachments'=>$m->relationLoaded('attachments')?$m->attachments->map(fn($a)=>['id'=>$a->id,'original_name'=>$a->original_name,'mime_type'=>$a->mime_type,'size_bytes'=>$a->size_bytes]):[],'created_at'=>$m->created_at?->toISOString()]))];} }
