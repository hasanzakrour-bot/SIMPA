<?php

declare(strict_types=1);

namespace Modules\Administration\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Throwable;

final class SystemHealthService
{
    /** @return array<string, mixed> */
    public function status(): array
    {
        return [
            'application' => config('app.name'),
            'environment' => app()->environment(),
            'timestamp' => now()->toIso8601String(),
            'services' => [
                'database' => $this->databaseStatus(),
                'redis' => $this->redisStatus(),
            ],
        ];
    }

    /** @return array{status: string} */
    private function databaseStatus(): array
    {
        try {
            DB::connection()->getPdo();

            return ['status' => 'up'];
        } catch (Throwable) {
            return ['status' => 'down'];
        }
    }

    /** @return array{status: string} */
    private function redisStatus(): array
    {
        try {
            Redis::connection()->ping();

            return ['status' => 'up'];
        } catch (Throwable) {
            return ['status' => 'down'];
        }
    }
}
