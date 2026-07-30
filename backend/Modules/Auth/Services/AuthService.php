<?php

declare(strict_types=1);

namespace Modules\Auth\Services;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Modules\Profiles\Models\InvestorProfile;
use Modules\Profiles\Models\StartupOwnerProfile;
use Modules\Profiles\Models\UserProfile;

final class AuthService
{
    /** @return array{user: User, token: string} */
    public function register(array $data): array
    {
        return DB::transaction(function () use ($data): array {
            $role = UserRole::from($data['role']);

            $user = User::query()->create([
                'name' => $data['name'],
                'email' => mb_strtolower($data['email']),
                'password' => $data['password'],
                'status' => AccountStatus::PENDING,
            ]);

            $user->assignRole($role->value);

            UserProfile::query()->create([
                'user_id' => $user->id,
                'preferred_language' => 'ar',
            ]);

            if ($role === UserRole::STARTUP_OWNER) {
                StartupOwnerProfile::query()->create(['user_id' => $user->id]);
            }

            if ($role === UserRole::INVESTOR) {
                InvestorProfile::query()->create(['user_id' => $user->id]);
            }

            $deviceName = $data['device_name'] ?? 'simpa-web';
            $token = $user->createToken($deviceName)->plainTextToken;

            return [
                'user' => $user->load('roles'),
                'token' => $token,
            ];
        });
    }

    /** @return array{user: User, token: string} */
    public function login(array $data): array
    {
        $user = User::query()
            ->where('email', mb_strtolower($data['email']))
            ->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['بيانات تسجيل الدخول غير صحيحة.'],
            ]);
        }

        if (in_array($user->status, [AccountStatus::SUSPENDED, AccountStatus::DEACTIVATED], true)) {
            throw ValidationException::withMessages([
                'email' => ['الحساب موقوف أو غير مفعّل.'],
            ]);
        }

        $deviceName = $data['device_name'] ?? 'simpa-web';
        $token = $user->createToken($deviceName)->plainTextToken;

        return [
            'user' => $user->load('roles'),
            'token' => $token,
        ];
    }

    public function logout(User $user): void
    {
        $user->currentAccessToken()?->delete();
    }

    public function logoutAll(User $user): void
    {
        $user->tokens()->delete();
    }
}
