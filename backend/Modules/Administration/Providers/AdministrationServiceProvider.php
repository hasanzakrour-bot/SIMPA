<?php

declare(strict_types=1);

namespace Modules\Administration\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Administration\Console\SimpaHealthAuditCommand;

final class AdministrationServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([SimpaHealthAuditCommand::class]);
        }
    }
}
