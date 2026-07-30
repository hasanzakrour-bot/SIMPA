<?php

declare(strict_types=1);

namespace Modules\Administration\Controllers;

use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Modules\Administration\Services\SystemHealthService;

final class HealthController
{
    public function __construct(
        private readonly SystemHealthService $systemHealthService
    ) {
    }

    public function __invoke(): JsonResponse
    {
        return ApiResponse::success(
            data: $this->systemHealthService->status(),
            message: 'SIMPA API تعمل بصورة صحيحة.'
        );
    }
}
