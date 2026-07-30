<?php

declare(strict_types=1);

namespace Modules\Locations\Providers;

use Illuminate\Support\ServiceProvider;

final class LocationsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Reserved for repository bindings when location administration is introduced.
    }
}
