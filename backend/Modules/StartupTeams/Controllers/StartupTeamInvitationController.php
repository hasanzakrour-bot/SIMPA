<?php

declare(strict_types=1);

namespace Modules\StartupTeams\Controllers;

use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\StartupTeams\Resources\StartupTeamMemberResource;
use Modules\StartupTeams\Services\StartupTeamService;

final class StartupTeamInvitationController extends Controller
{
    public function accept(Request $request, string $token, StartupTeamService $service): JsonResponse
    {
        $member = $service->accept($request->user(), $token);
        return ApiResponse::success(new StartupTeamMemberResource($member), 'تم قبول دعوة الفريق.');
    }
}
