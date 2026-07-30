<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

final class BroadcastServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // SIMPA registers /broadcasting/auth explicitly in the Conversations module.
        // Only channel authorization callbacks belong in this provider.
        require base_path('routes/channels.php');
    }
}
