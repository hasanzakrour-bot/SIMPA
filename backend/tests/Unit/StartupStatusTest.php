<?php

declare(strict_types=1);

namespace Tests\Unit;

use Modules\Startups\Enums\StartupStatus;
use PHPUnit\Framework\TestCase;

final class StartupStatusTest extends TestCase
{
    public function test_only_draft_and_changes_requested_are_owner_editable(): void
    {
        self::assertTrue(StartupStatus::DRAFT->isEditableByOwner());
        self::assertTrue(StartupStatus::CHANGES_REQUESTED->isEditableByOwner());
        self::assertFalse(StartupStatus::PENDING_REVIEW->isEditableByOwner());
        self::assertFalse(StartupStatus::PUBLISHED->isEditableByOwner());
    }

    public function test_only_published_is_publicly_visible(): void
    {
        self::assertTrue(StartupStatus::PUBLISHED->isPubliclyVisible());
        self::assertFalse(StartupStatus::APPROVED->isPubliclyVisible());
    }
}
