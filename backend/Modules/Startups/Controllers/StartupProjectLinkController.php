<?php

declare(strict_types=1);

namespace Modules\Startups\Controllers;

use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Modules\Startups\Models\StartupProject;
use Modules\Startups\Requests\ReplaceStartupProjectLinksRequest;
use Modules\Startups\Resources\StartupProjectLinkResource;

final class StartupProjectLinkController extends Controller
{
    public function replace(ReplaceStartupProjectLinksRequest $request, StartupProject $startupProject): JsonResponse
    {
        $links = DB::transaction(function () use ($request, $startupProject) {
            $startupProject->links()->delete();
            foreach (array_values($request->validated('links')) as $index => $link) {
                $startupProject->links()->create([...$link, 'sort_order' => $index + 1]);
            }
            return $startupProject->links()->orderBy('sort_order')->get();
        });
        return ApiResponse::success(StartupProjectLinkResource::collection($links), 'تم حفظ روابط المشروع.');
    }
}
