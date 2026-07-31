<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Broadcast;
use Modules\Conversations\Services\PrivateChannelAuthorizationService;

Broadcast::channel('user.{userId}', static fn ($user, int $userId): bool =>
    app(PrivateChannelAuthorizationService::class)->canAccessChannel($user, 'user.'.$userId));

Broadcast::channel('conversation.{conversationId}', static fn ($user, int $conversationId): bool =>
    app(PrivateChannelAuthorizationService::class)->canAccessChannel($user, 'conversation.'.$conversationId));

Broadcast::channel('deal.{dealId}', static fn ($user, int $dealId): bool =>
    app(PrivateChannelAuthorizationService::class)->canAccessChannel($user, 'deal.'.$dealId));

Broadcast::channel('support-ticket.{ticketId}', static fn ($user, int $ticketId): bool =>
    app(PrivateChannelAuthorizationService::class)->canAccessChannel($user, 'support-ticket.'.$ticketId));
