<?php

declare(strict_types=1);
namespace Tests\Unit;
use Modules\Deals\Enums\DealStatus; use Modules\Deals\Services\DealTransitionMap; use PHPUnit\Framework\TestCase;
final class DealTransitionMapTest extends TestCase { public function test_only_declared_transitions_are_allowed(): void{$map=new DealTransitionMap();$this->assertTrue($map->can(DealStatus::NEW,DealStatus::NDA_PENDING));$this->assertFalse($map->can(DealStatus::NEW,DealStatus::COMPLETED));$this->assertTrue($map->can(DealStatus::FUNDED,DealStatus::COMPLETED));} }
