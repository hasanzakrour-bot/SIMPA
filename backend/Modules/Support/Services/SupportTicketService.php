<?php

declare(strict_types=1);

namespace Modules\Support\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\Support\Enums\SupportTicketStatus;
use Modules\Support\Events\SupportMessageSent;
use Modules\Support\Models\SupportTicket;

final class SupportTicketService
{
    public function create(User $user, array $data): SupportTicket
    {
        return DB::transaction(function () use ($user, $data): SupportTicket {
            $ticket = SupportTicket::query()->create([
                'requester_user_id' => $user->id,
                'reference' => 'SUP-'.now()->format('ymd').'-'.Str::upper(Str::random(6)),
                'category' => $data['category'],
                'priority' => $data['priority'] ?? 'normal',
                'status' => SupportTicketStatus::OPEN,
                'subject' => $data['subject'],
                'last_message_at' => now(),
            ]);

            $message = $ticket->messages()->create([
                'sender_user_id' => $user->id,
                'body' => $data['message'],
                'is_internal' => false,
            ]);

            SupportMessageSent::dispatch($message);
            return $this->load($ticket, $user);
        });
    }

    public function addMessage(User $user, SupportTicket $ticket, array $data): SupportTicket
    {
        return DB::transaction(function () use ($user, $ticket, $data): SupportTicket {
            $isManager = $user->can('support.tickets.manage');
            $message = $ticket->messages()->create([
                'sender_user_id' => $user->id,
                'body' => $data['body'],
                'is_internal' => $isManager && (bool) ($data['is_internal'] ?? false),
            ]);

            $updates = ['last_message_at' => now()];
            if ($ticket->requester_user_id === $user->id && $ticket->status === SupportTicketStatus::WAITING_FOR_USER) {
                $updates['status'] = SupportTicketStatus::IN_PROGRESS;
            }
            if ($isManager && $ticket->status === SupportTicketStatus::OPEN) {
                $updates['status'] = SupportTicketStatus::IN_PROGRESS;
                $updates['assigned_to_user_id'] = $ticket->assigned_to_user_id ?? $user->id;
            }
            $ticket->update($updates);
            SupportMessageSent::dispatch($message);
            return $this->load($ticket->fresh(), $user);
        });
    }

    public function manage(SupportTicket $ticket, array $data, User $actor): SupportTicket
    {
        if (array_key_exists('status', $data)) {
            $status = SupportTicketStatus::from($data['status']);
            $data['resolved_at'] = $status === SupportTicketStatus::RESOLVED ? now() : null;
            $data['closed_at'] = $status === SupportTicketStatus::CLOSED ? now() : null;
        }
        $ticket->update($data);
        return $this->load($ticket->fresh(), $actor);
    }

    public function load(SupportTicket $ticket, ?User $viewer = null): SupportTicket
    {
        $canSeeInternal = $viewer?->can('support.tickets.manage') === true;
        return $ticket->load([
            'requester:id,name,email',
            'assignee:id,name,email',
            'messages' => function ($query) use ($canSeeInternal): void {
                if (! $canSeeInternal) {
                    $query->where('is_internal', false);
                }
                $query->with('sender:id,name,email');
            },
        ])->loadCount('messages');
    }
}
