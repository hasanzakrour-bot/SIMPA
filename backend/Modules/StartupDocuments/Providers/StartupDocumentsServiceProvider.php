<?php

declare(strict_types=1);

namespace Modules\StartupDocuments\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Modules\StartupDocuments\Models\StartupDocument;
use Modules\StartupDocuments\Policies\StartupDocumentPolicy;

final class StartupDocumentsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::policy(StartupDocument::class, StartupDocumentPolicy::class);
    }
}
