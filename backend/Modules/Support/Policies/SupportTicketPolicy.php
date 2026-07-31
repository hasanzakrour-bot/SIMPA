<?php

declare(strict_types=1);

namespace Modules\Support\Policies;

use App\Models\User;
use Modules\Support\Models\SupportTicket;

final class SupportTicketPolicy
{
    public function viewAny(User $user): bool { return true; }
    public function view(User $user, SupportTicket $ticket): bool
    {
        return $ticket->requester_user_id === $user->id || $user->can('support.tickets.manage');
    }
    public function create(User $user): bool { return $user->status?->value === 'active'; }
    public function reply(User $user, SupportTicket $ticket): bool
    {
        return $this->view($user, $ticket) && $ticket->status->value !== 'closed';
    }
    public function manage(User $user, SupportTicket $ticket): bool { return $user->can('support.tickets.manage'); }
}
