<?php

declare(strict_types=1);

namespace Modules\Matching\Controllers;

use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Matching\Models\MatchSetting;
use Modules\Matching\Requests\UpdateMatchSettingsRequest;
use Modules\Matching\Resources\MatchSettingResource;
use Modules\Matching\Services\MatchSettingsService;

final class AdminMatchSettingController extends Controller
{
    public function index(Request $request, MatchSettingsService $service): JsonResponse
    {
        $this->authorize('viewAny', MatchSetting::class);

        return ApiResponse::success(
            MatchSettingResource::collection($service->ensureDefaults()),
            'تم جلب إعدادات المطابقة.'
        );
    }

    public function update(UpdateMatchSettingsRequest $request, MatchSettingsService $service): JsonResponse
    {
        $this->authorize('viewAny', MatchSetting::class);

        return ApiResponse::success(
            MatchSettingResource::collection(
                $service->update($request->user(), $request->validated('settings'))
            ),
            'تم تحديث أوزان المطابقة.'
        );
    }
}
