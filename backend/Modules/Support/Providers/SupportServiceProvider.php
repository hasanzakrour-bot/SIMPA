<?php

declare(strict_types=1);

namespace Modules\Support\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Modules\Support\Models\SupportTicket;
use Modules\Support\Policies\SupportTicketPolicy;

final class SupportServiceProvider extends ServiceProvider
{
    public function register(): void {}
    public function boot(): void { Gate::policy(SupportTicket::class, SupportTicketPolicy::class); }
}
