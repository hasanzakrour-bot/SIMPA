<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Matching\Services\MatchSettingsService;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

final class Phase5PermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (['matches.view', 'matches.recalculate', 'matches.manage-settings'] as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        Role::findOrCreate('super_admin', 'web')->givePermissionTo([
            'matches.view', 'matches.recalculate', 'matches.manage-settings',
        ]);
        Role::findOrCreate('reviewer', 'web')->givePermissionTo([
            'matches.view', 'matches.recalculate',
        ]);
        Role::findOrCreate('investor', 'web')->givePermissionTo([
            'matches.view', 'matches.recalculate',
        ]);
        Role::findOrCreate('startup_owner', 'web')->givePermissionTo([
            'matches.view', 'matches.recalculate',
        ]);

        app(MatchSettingsService::class)->ensureDefaults();
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
