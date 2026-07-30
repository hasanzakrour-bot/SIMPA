<?php

declare(strict_types=1);

namespace Modules\Categories\Controllers;

use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Modules\Categories\Resources\StartupCategoryResource;
use Modules\Categories\Services\CategoryQueryService;

final class StartupCategoryController extends Controller
{
    public function index(CategoryQueryService $service): JsonResponse
    {
        return ApiResponse::success(
            StartupCategoryResource::collection($service->activeTree()),
            'تم جلب مجالات المشاريع.'
        );
    }
}
