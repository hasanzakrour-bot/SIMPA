<?php

declare(strict_types=1);
namespace Modules\Conversations\Policies;
use App\Models\User; use Modules\Conversations\Models\Conversation;
final class ConversationPolicy { public function view(User $u,Conversation $c): bool{return $u->hasRole('super_admin')||$c->participants()->where('user_id',$u->id)->whereNull('blocked_at')->exists();} public function message(User $u,Conversation $c): bool{return $this->view($u,$c)&&$c->status->value==='active';} }
