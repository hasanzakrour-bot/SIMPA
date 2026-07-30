<?php

declare(strict_types=1);

namespace Modules\StartupTeams\Controllers;

use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\StartupTeams\Models\StartupTeamMember;
use Modules\StartupTeams\Requests\StoreStartupTeamMemberRequest;
use Modules\StartupTeams\Requests\UpdateStartupTeamMemberRequest;
use Modules\StartupTeams\Resources\StartupTeamMemberResource;
use Modules\StartupTeams\Services\StartupTeamService;
use Modules\Startups\Models\StartupProject;

final class StartupTeamMemberController extends Controller
{
    public function index(Request $request, StartupProject $startupProject): JsonResponse
    {
        $this->authorize('view', $startupProject);
        $members = $startupProject->teamMembers()->with(['project','user'])->orderBy('id')->get();
        return ApiResponse::success(StartupTeamMemberResource::collection($members), 'تم جلب أعضاء الفريق.');
    }

    public function store(StoreStartupTeamMemberRequest $request, StartupProject $startupProject, StartupTeamService $service): JsonResponse
    {
        $this->authorize('manageTeam', $startupProject);
        $member = $service->invite($request->user(), $startupProject->load('owner'), $request->validated());
        return ApiResponse::success(new StartupTeamMemberResource($member), 'تمت دعوة عضو الفريق.', 201);
    }

    public function update(UpdateStartupTeamMemberRequest $request, StartupProject $startupProject, StartupTeamMember $teamMember, StartupTeamService $service): JsonResponse
    {
        $this->ensureBelongs($startupProject, $teamMember);
        $this->authorize('manageTeam', $startupProject);
        return ApiResponse::success(new StartupTeamMemberResource($service->update($request->user(), $teamMember, $request->validated())), 'تم تحديث عضو الفريق.');
    }

    public function destroy(Request $request, StartupProject $startupProject, StartupTeamMember $teamMember, StartupTeamService $service): JsonResponse
    {
        $this->ensureBelongs($startupProject, $teamMember);
        $this->authorize('manageTeam', $startupProject);
        $service->remove($request->user(), $teamMember);
        return ApiResponse::success(null, 'تمت إزالة عضو الفريق.');
    }

    public function resend(Request $request, StartupProject $startupProject, StartupTeamMember $teamMember, StartupTeamService $service): JsonResponse
    {
        $this->ensureBelongs($startupProject, $teamMember);
        $this->authorize('manageTeam', $startupProject);
        return ApiResponse::success(new StartupTeamMemberResource($service->resend($request->user(), $teamMember->load('project.owner'))), 'تمت إعادة إرسال الدعوة.');
    }

    private function ensureBelongs(StartupProject $project, StartupTeamMember $member): void
    {
        abort_unless($member->startup_project_id === $project->id, 404);
    }
}
