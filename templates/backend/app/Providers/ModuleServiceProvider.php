<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\Facades\File;
use Illuminate\Support\ServiceProvider;

final class ModuleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        foreach ($this->moduleProviders() as $providerClass) {
            $this->app->register($providerClass);
        }
    }

    public function boot(): void
    {
        foreach ($this->moduleDirectories() as $moduleDirectory) {
            $apiRoutes = $moduleDirectory . '/Routes/api.php';
            $webRoutes = $moduleDirectory . '/Routes/web.php';
            $migrations = $moduleDirectory . '/Database/Migrations';

            if (File::exists($apiRoutes)) {
                $this->loadRoutesFrom($apiRoutes);
            }

            if (File::exists($webRoutes)) {
                $this->loadRoutesFrom($webRoutes);
            }

            if (File::isDirectory($migrations)) {
                $this->loadMigrationsFrom($migrations);
            }
        }
    }

    /** @return array<int, string> */
    private function moduleDirectories(): array
    {
        $modulesPath = base_path('Modules');

        if (! File::isDirectory($modulesPath)) {
            return [];
        }

        return File::directories($modulesPath);
    }

    /** @return array<int, class-string> */
    private function moduleProviders(): array
    {
        $providers = [];

        foreach ($this->moduleDirectories() as $moduleDirectory) {
            $moduleName = basename($moduleDirectory);
            $providerClass = "Modules\\{$moduleName}\\Providers\\{$moduleName}ServiceProvider";

            if (class_exists($providerClass)) {
                $providers[] = $providerClass;
            }
        }

        return $providers;
    }
}
