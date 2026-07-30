<?php

declare(strict_types=1);

namespace Modules\InvestmentPreferences\Controllers;

use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\InvestmentPreferences\Models\InvestorPreference;
use Modules\InvestmentPreferences\Requests\UpdateInvestorPreferenceRequest;
use Modules\InvestmentPreferences\Resources\InvestorPreferenceResource;
use Modules\InvestmentPreferences\Services\InvestorPreferenceService;

final class InvestorPreferenceController extends Controller
{
    public function show(Request $request, InvestorPreferenceService $service): JsonResponse
    {
        $this->authorize('viewAny', InvestorPreference::class);

        return ApiResponse::success(
            new InvestorPreferenceResource($service->getOrCreate($request->user())),
            'تم جلب تفضيلات الاستثمار.'
        );
    }

    public function update(UpdateInvestorPreferenceRequest $request, InvestorPreferenceService $service): JsonResponse
    {
        $existing = InvestorPreference::query()->where('user_id', $request->user()->id)->first();
        $existing === null
            ? $this->authorize('create', InvestorPreference::class)
            : $this->authorize('update', $existing);

        return ApiResponse::success(
            new InvestorPreferenceResource($service->update($request->user(), $request->validated())),
            'تم حفظ تفضيلات الاستثمار.'
        );
    }
}
