<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\UserRole;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

final class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $permissions = [
            'profiles.view','profiles.update',
            'startups.view','startups.create','startups.update','startups.delete','startups.submit','startups.review','startups.approve','startups.reject','startups.publish','startups.documents.manage',
            'startups.team.manage','startups.metrics.manage','startups.financials.manage','startups.ecosystem.manage','startups.ownership.manage',
            'categories.manage','investors.view','investors.verify','matches.view','matches.recalculate','matches.manage-settings',
            'interests.create','interests.respond','interests.withdraw','offers.create','offers.respond','offers.negotiate','offers.accept','offers.reject',
            'deals.view','deals.manage','deals.change-stage','data-room.manage','data-room.request-access','data-room.grant-access','data-room.download',
            'meetings.create','meetings.respond','meetings.update','messages.send','messages.report','users.manage','verifications.manage','reports.manage','settings.manage','locations.manage','audit-logs.view',
        ];
        foreach ($permissions as $permissionName) { Permission::findOrCreate($permissionName, 'web'); }
        $superAdmin = Role::findOrCreate(UserRole::SUPER_ADMIN->value, 'web');
        $reviewer = Role::findOrCreate(UserRole::REVIEWER->value, 'web');
        $startupOwner = Role::findOrCreate(UserRole::STARTUP_OWNER->value, 'web');
        $investor = Role::findOrCreate(UserRole::INVESTOR->value, 'web');
        $superAdmin->syncPermissions($permissions);
        $reviewer->syncPermissions(['profiles.view','startups.view','startups.review','startups.approve','startups.reject','investors.view','investors.verify','verifications.manage','reports.manage']);
        $startupOwner->syncPermissions([
            'profiles.view','profiles.update','startups.view','startups.create','startups.update','startups.delete','startups.submit','startups.documents.manage',
            'startups.team.manage','startups.metrics.manage','startups.financials.manage','startups.ecosystem.manage','startups.ownership.manage',
            'interests.respond','offers.respond','offers.negotiate','offers.accept','offers.reject','deals.view','data-room.manage','data-room.grant-access','meetings.create','meetings.respond','meetings.update','messages.send','messages.report',
        ]);
        $investor->syncPermissions(['profiles.view','profiles.update','startups.view','matches.view','interests.create','interests.withdraw','offers.create','offers.negotiate','offers.accept','offers.reject','deals.view','data-room.request-access','data-room.download','meetings.create','meetings.respond','meetings.update','messages.send','messages.report']);
    }
}
