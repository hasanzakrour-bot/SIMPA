<?php

declare(strict_types=1);

namespace Modules\Auth\Controllers;

use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Auth\Requests\LoginRequest;
use Modules\Auth\Requests\RegisterRequest;
use Modules\Auth\Resources\AuthenticatedUserResource;
use Modules\Auth\Services\AuthService;

final class AuthController extends Controller
{
    public function __construct(private readonly AuthService $authService)
    {
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        $session = $this->authService->register($request->validated());

        return ApiResponse::success([
            'token_type' => 'Bearer',
            'access_token' => $session['token'],
            'user' => new AuthenticatedUserResource($session['user']),
        ], 'تم إنشاء الحساب بنجاح.', 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $session = $this->authService->login($request->validated());

        return ApiResponse::success([
            'token_type' => 'Bearer',
            'access_token' => $session['token'],
            'user' => new AuthenticatedUserResource($session['user']),
        ], 'تم تسجيل الدخول بنجاح.');
    }

    public function me(Request $request): JsonResponse
    {
        return ApiResponse::success(
            new AuthenticatedUserResource($request->user()->load('roles')),
            'تم جلب بيانات المستخدم.'
        );
    }

    public function logout(Request $request): JsonResponse
    {
        $this->authService->logout($request->user());

        return ApiResponse::success(null, 'تم تسجيل الخروج بنجاح.');
    }

    public function logoutAll(Request $request): JsonResponse
    {
        $this->authService->logoutAll($request->user());

        return ApiResponse::success(null, 'تم تسجيل الخروج من جميع الأجهزة.');
    }
}
