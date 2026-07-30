<?php

declare(strict_types=1);

namespace Modules\Deals\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Modules\Deals\Models\Deal;

final class DealStageChanged implements ShouldBroadcast
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(
        public readonly Deal $deal,
        public readonly string $fromStatus,
        public readonly string $toStatus,
    ) {
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('deal.'.$this->deal->id),
            new PrivateChannel('user.'.$this->deal->investor_user_id),
            new PrivateChannel('user.'.$this->deal->project()->value('owner_user_id')),
        ];
    }

    public function broadcastAs(): string
    {
        return 'deal.stage.changed';
    }

    public function broadcastWith(): array
    {
        return [
            'deal_id' => $this->deal->id,
            'from_status' => $this->fromStatus,
            'to_status' => $this->toStatus,
        ];
    }
}
