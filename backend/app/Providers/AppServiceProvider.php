<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->register(ModuleServiceProvider::class);
    }

    public function boot(): void
    {
        // Global application bootstrapping belongs here only when it is cross-module.
    }
}
