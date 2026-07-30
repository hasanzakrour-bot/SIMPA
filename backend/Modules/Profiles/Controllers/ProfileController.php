<?php

declare(strict_types=1);

namespace Modules\Profiles\Controllers;

use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Profiles\Requests\UpdateInvestorProfileRequest;
use Modules\Profiles\Requests\UpdateStartupOwnerProfileRequest;
use Modules\Profiles\Requests\UpdateUserProfileRequest;
use Modules\Profiles\Resources\InvestorProfileResource;
use Modules\Profiles\Resources\StartupOwnerProfileResource;
use Modules\Profiles\Resources\UserProfileResource;
use Modules\Profiles\Services\ProfileService;

final class ProfileController extends Controller
{
    public function __construct(private readonly ProfileService $profileService)
    {
    }

    public function show(Request $request): JsonResponse
    {
        $profile = $this->profileService->commonProfile($request->user());
        $this->authorize('view', $profile);

        return ApiResponse::success(new UserProfileResource($profile), 'تم جلب الملف الشخصي.');
    }

    public function update(UpdateUserProfileRequest $request): JsonResponse
    {
        $profile = $this->profileService->commonProfile($request->user());
        $this->authorize('update', $profile);

        return ApiResponse::success(
            new UserProfileResource($this->profileService->updateCommon($request->user(), $request->validated())),
            'تم تحديث الملف الشخصي.'
        );
    }

    public function showStartupOwner(Request $request): JsonResponse
    {
        $profile = $this->profileService->startupOwnerProfile($request->user());
        $this->authorize('view', $profile);

        return ApiResponse::success(new StartupOwnerProfileResource($profile), 'تم جلب ملف صاحب المشروع.');
    }

    public function updateStartupOwner(UpdateStartupOwnerProfileRequest $request): JsonResponse
    {
        $profile = $this->profileService->startupOwnerProfile($request->user());
        $this->authorize('update', $profile);

        return ApiResponse::success(
            new StartupOwnerProfileResource($this->profileService->updateStartupOwner($request->user(), $request->validated())),
            'تم تحديث ملف صاحب المشروع.'
        );
    }

    public function showInvestor(Request $request): JsonResponse
    {
        $profile = $this->profileService->investorProfile($request->user());
        $this->authorize('view', $profile);

        return ApiResponse::success(new InvestorProfileResource($profile), 'تم جلب ملف المستثمر.');
    }

    public function updateInvestor(UpdateInvestorProfileRequest $request): JsonResponse
    {
        $profile = $this->profileService->investorProfile($request->user());
        $this->authorize('update', $profile);

        return ApiResponse::success(
            new InvestorProfileResource($this->profileService->updateInvestor($request->user(), $request->validated())),
            'تم تحديث ملف المستثمر.'
        );
    }
}
