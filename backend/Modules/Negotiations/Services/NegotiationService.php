<?php

declare(strict_types=1);
namespace Modules\Negotiations\Services;
use App\Models\User; use Modules\AuditLogs\Services\AuditLogger; use Modules\Negotiations\Enums\NegotiationMessageType; use Modules\Negotiations\Models\NegotiationMessage; use Modules\Negotiations\Models\NegotiationThread;
final class NegotiationService { public function __construct(private readonly AuditLogger $audit){} public function addMessage(User $actor,NegotiationThread $thread,string $body): NegotiationMessage{$message=NegotiationMessage::query()->create(['negotiation_thread_id'=>$thread->id,'sender_user_id'=>$actor->id,'type'=>NegotiationMessageType::MESSAGE,'body'=>$body]);$this->audit->log($actor,'negotiation.message.created',$message);return $message->fresh('sender');} }
