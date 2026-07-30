<?php

declare(strict_types=1);
namespace Modules\Meetings\Resources;
use Illuminate\Http\Request; use Illuminate\Http\Resources\Json\JsonResource;
final class MeetingResource extends JsonResource { public function toArray(Request $request): array{return ['id'=>$this->id,'startup_project_id'=>$this->startup_project_id,'deal_id'=>$this->deal_id,'organized_by_user_id'=>$this->organized_by_user_id,'type'=>$this->type->value,'status'=>$this->status->value,'scheduled_at'=>$this->scheduled_at?->toISOString(),'duration_minutes'=>$this->duration_minutes,'meeting_url'=>$this->meeting_url,'location'=>$this->location,'agenda'=>$this->agenda,'summary'=>$this->summary,'next_actions'=>$this->next_actions,'participants'=>$this->whenLoaded('participants',fn()=> $this->participants->map(fn($p)=>['user_id'=>$p->user_id,'name'=>$p->user?->name,'response'=>$p->response]))];} }
