<?php

declare(strict_types=1);

namespace Tests\Unit\Enums;

use App\Enums\UserRole;
use PHPUnit\Framework\TestCase;

final class UserRoleTest extends TestCase
{
    public function test_user_roles_have_stable_values(): void
    {
        self::assertSame('super_admin', UserRole::SUPER_ADMIN->value);
        self::assertSame('reviewer', UserRole::REVIEWER->value);
        self::assertSame('startup_owner', UserRole::STARTUP_OWNER->value);
        self::assertSame('investor', UserRole::INVESTOR->value);
    }
}
