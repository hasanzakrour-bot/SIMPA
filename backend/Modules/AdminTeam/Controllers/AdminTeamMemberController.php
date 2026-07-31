<?php

declare(strict_types=1);

namespace Modules\AdminTeam\Controllers;

use App\Enums\AccountStatus;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Modules\AdminTeam\Requests\StoreAdminTeamMemberRequest;
use Modules\AdminTeam\Requests\UpdateAdminTeamMemberRequest;
use Modules\AdminTeam\Resources\AdminTeamMemberResource;
use Spatie\Permission\Models\Permission;

final class AdminTeamMemberController extends Controller
{
    private const ROLES = ['reviewer', 'support_agent', 'platform_analyst'];

    public function index(Request $request): JsonResponse
    {
        abort_unless($request->user()->can('admin-team.manage'), 403);
        $members = User::query()->role(self::ROLES)->with('roles')->latest()->get();
        return ApiResponse::success(AdminTeamMemberResource::collection($members), 'تم جلب فريق الإدارة.');
    }

    public function options(Request $request): JsonResponse
    {
        abort_unless($request->user()->can('admin-team.manage'), 403);
        return ApiResponse::success([
            'roles' => [
                ['value' => 'reviewer', 'label_ar' => 'مدقق', 'label_en' => 'Reviewer'],
                ['value' => 'support_agent', 'label_ar' => 'موظف دعم', 'label_en' => 'Support agent'],
                ['value' => 'platform_analyst', 'label_ar' => 'محلل منصة', 'label_en' => 'Platform analyst'],
            ],
            'permissions' => Permission::query()->orderBy('name')->pluck('name')->values(),
        ], 'تم جلب خيارات الفريق.');
    }

    public function store(StoreAdminTeamMemberRequest $request): JsonResponse
    {
        $data = $request->validated();
        $temporaryPassword = $data['password'] ?? Str::random(24);
        $member = User::query()->create([
            'name' => $data['name'], 'email' => $data['email'], 'password' => Hash::make($temporaryPassword), 'status' => AccountStatus::ACTIVE,
        ]);
        $member->syncRoles([$data['role']]);
        if (array_key_exists('permissions', $data)) { $member->syncPermissions($data['permissions']); }
        return ApiResponse::success([
            'member' => new AdminTeamMemberResource($member),
            'temporary_password' => $temporaryPassword,
        ], 'تم إنشاء عضو فريق الإدارة.', 201);
    }

    public function update(UpdateAdminTeamMemberRequest $request, User $user): JsonResponse
    {
        abort_if($user->hasRole('super_admin'), 422, 'لا يمكن تعديل مدير النظام من هذه الشاشة.');
        abort_unless($user->hasAnyRole(self::ROLES), 404);
        $data = $request->validated();
        if (array_key_exists('name', $data)) { $user->name = $data['name']; }
        if (array_key_exists('status', $data)) { $user->status = AccountStatus::from($data['status']); }
        $user->save();
        if (array_key_exists('role', $data)) { $user->syncRoles([$data['role']]); }
        if (array_key_exists('permissions', $data)) { $user->syncPermissions($data['permissions']); }
        if ($user->status !== AccountStatus::ACTIVE) { $user->tokens()->delete(); }
        return ApiResponse::success(new AdminTeamMemberResource($user), 'تم تحديث عضو فريق الإدارة.');
    }
}
