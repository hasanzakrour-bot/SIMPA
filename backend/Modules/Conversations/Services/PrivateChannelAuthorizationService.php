<?php

declare(strict_types=1);

namespace Modules\Conversations\Services;

use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Modules\Conversations\Models\Conversation;
use Modules\Deals\Models\Deal;
use Modules\Support\Models\SupportTicket;
use RuntimeException;

final class PrivateChannelAuthorizationService
{
    /**
     * @return array{auth:string}
     *
     * @throws AuthorizationException
     */
    public function authorize(User $user, string $socketId, string $channelName): array
    {
        if (! str_starts_with($channelName, 'private-')) {
            throw new AuthorizationException('Only private channels are supported.');
        }

        $channel = substr($channelName, strlen('private-'));

        if (! $this->canAccessChannel($user, $channel)) {
            throw new AuthorizationException('You are not authorized to access this channel.');
        }

        [$key, $secret] = $this->credentials();
        $signature = hash_hmac('sha256', $socketId.':'.$channelName, $secret);

        return ['auth' => $key.':'.$signature];
    }

    public function canAccessChannel(User $user, string $channel): bool
    {
        if (preg_match('/^user\.(\d+)$/', $channel, $matches) === 1) {
            return (int) $user->getKey() === (int) $matches[1];
        }

        if (preg_match('/^conversation\.(\d+)$/', $channel, $matches) === 1) {
            return $this->canAccessConversation($user, (int) $matches[1]);
        }

        if (preg_match('/^deal\.(\d+)$/', $channel, $matches) === 1) {
            return $this->canAccessDeal($user, (int) $matches[1]);
        }

        if (preg_match('/^support-ticket\.(\d+)$/', $channel, $matches) === 1) {
            return $this->canAccessSupportTicket($user, (int) $matches[1]);
        }

        return false;
    }

    public function canAccessConversation(User $user, int $conversationId): bool
    {
        return Conversation::query()
            ->whereKey($conversationId)
            ->whereHas('participants', static fn ($query) => $query
                ->where('user_id', $user->getKey())
                ->whereNull('blocked_at'))
            ->exists();
    }

    public function canAccessDeal(User $user, int $dealId): bool
    {
        if (method_exists($user, 'hasRole') && $user->hasRole('super_admin')) {
            return true;
        }

        return Deal::query()
            ->whereKey($dealId)
            ->where(static function ($query) use ($user): void {
                $query->where('investor_user_id', $user->getKey())
                    ->orWhereHas('project', static fn ($project) => $project
                        ->where('owner_user_id', $user->getKey()))
                    ->orWhereHas('participants', static fn ($participant) => $participant
                        ->where('user_id', $user->getKey()));
            })
            ->exists();
    }


    public function canAccessSupportTicket(User $user, int $ticketId): bool
    {
        if ($user->can('support.tickets.manage')) {
            return true;
        }

        return SupportTicket::query()
            ->whereKey($ticketId)
            ->where('requester_user_id', $user->getKey())
            ->exists();
    }

    /**
     * @return array{0:string,1:string}
     */
    private function credentials(): array
    {
        $key = (string) config('broadcasting.connections.reverb.key', '');
        $secret = (string) config('broadcasting.connections.reverb.secret', '');

        if (($key === '' || $secret === '') && app()->environment('testing')) {
            return ['simpa-test-key', 'simpa-test-secret'];
        }

        if ($key === '' || $secret === '') {
            throw new RuntimeException('Reverb application credentials are not configured.');
        }

        return [$key, $secret];
    }
}
