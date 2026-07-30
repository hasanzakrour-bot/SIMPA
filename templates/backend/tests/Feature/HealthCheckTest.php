<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class HealthCheckTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_endpoint_returns_standard_response(): void
    {
        $response = $this->getJson('/api/v1/health');

        $response
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.application', 'SIMPA')
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'application',
                    'environment',
                    'timestamp',
                    'services' => ['database', 'redis'],
                ],
            ]);
    }
}
