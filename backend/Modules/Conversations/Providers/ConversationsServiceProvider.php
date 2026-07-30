<?php

declare(strict_types=1);

namespace Modules\Conversations\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Modules\Conversations\Models\Conversation;
use Modules\Conversations\Policies\ConversationPolicy;

final class ConversationsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::policy(Conversation::class, ConversationPolicy::class);
        require_once base_path('routes/channels.php');
    }
}
