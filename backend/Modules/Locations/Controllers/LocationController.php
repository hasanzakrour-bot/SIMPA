<?php

declare(strict_types=1);

namespace Modules\Locations\Controllers;

use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Modules\Locations\Models\Country;
use Modules\Locations\Models\Governorate;
use Modules\Locations\Resources\CityResource;
use Modules\Locations\Resources\CountryResource;
use Modules\Locations\Resources\GovernorateResource;
use Modules\Locations\Services\LocationQueryService;

final class LocationController extends Controller
{
    public function __construct(private readonly LocationQueryService $locationQueryService)
    {
    }

    public function countries(): JsonResponse
    {
        return ApiResponse::success(
            CountryResource::collection($this->locationQueryService->countries()),
            'تم جلب الدول.'
        );
    }

    public function governorates(Country $country): JsonResponse
    {
        return ApiResponse::success(
            GovernorateResource::collection($this->locationQueryService->governorates($country)),
            'تم جلب المحافظات.'
        );
    }

    public function cities(Governorate $governorate): JsonResponse
    {
        return ApiResponse::success(
            CityResource::collection($this->locationQueryService->cities($governorate)),
            'تم جلب المدن.'
        );
    }
}
