<?php

declare(strict_types=1);
namespace Modules\DataRooms\Resources;
use Illuminate\Http\Request; use Illuminate\Http\Resources\Json\JsonResource;
final class DataRoomResource extends JsonResource { public function toArray(Request $request): array{return ['id'=>$this->id,'startup_project_id'=>$this->startup_project_id,'is_active'=>$this->is_active,'folders'=>$this->whenLoaded('folders',fn()=> $this->folders->map(fn($f)=>['id'=>$f->id,'name'=>$f->name,'parent_id'=>$f->parent_id,'files'=>$f->relationLoaded('files')?$f->files->map(fn($file)=>['id'=>$file->id,'original_name'=>$file->original_name,'mime_type'=>$file->mime_type,'size_bytes'=>$file->size_bytes,'version'=>$file->version,'download_allowed'=>$file->download_allowed,'nda_required'=>$file->nda_required,'created_at'=>$file->created_at?->toISOString()]):[]])),'access_requests'=>$this->whenLoaded('accessRequests',fn()=> $this->accessRequests->map(fn($r)=>['id'=>$r->id,'investor_user_id'=>$r->investor_user_id,'status'=>$r->status->value,'message'=>$r->message,'expires_at'=>$r->expires_at?->toISOString()]))];} }
