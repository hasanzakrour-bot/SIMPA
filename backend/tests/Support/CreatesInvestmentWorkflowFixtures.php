<?php

declare(strict_types=1);
namespace Tests\Support;
use App\Enums\AccountStatus; use App\Models\User; use Modules\Startups\Models\StartupProject; use Spatie\Permission\Models\Role;
trait CreatesInvestmentWorkflowFixtures { protected function workflowUser(string $role): User{Role::findOrCreate($role,'web');$user=User::factory()->create(['status'=>AccountStatus::ACTIVE]);$user->assignRole($role);return $user;} protected function publishedProject(User $owner): StartupProject{return StartupProject::factory()->published()->create(['owner_user_id'=>$owner->id]);} }
