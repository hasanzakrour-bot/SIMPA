<?php

declare(strict_types=1);

namespace Modules\Profiles\Services;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Locations\Models\City;
use Modules\Locations\Models\Governorate;
use Modules\AuditLogs\Services\AuditLogger;
use Modules\Profiles\Models\InvestorProfile;
use Modules\Profiles\Models\StartupOwnerProfile;
use Modules\Profiles\Models\UserProfile;

final class ProfileService
{
    public function __construct(
        private readonly ProfileCompletionCalculator $completionCalculator,
        private readonly AuditLogger $auditLogger,
    ) {
    }

    public function commonProfile(User $user): UserProfile
    {
        return UserProfile::query()->firstOrCreate(
            ['user_id' => $user->id],
            ['preferred_language' => 'ar']
        );
    }

    public function updateCommon(User $user, array $data): UserProfile
    {
        $this->validateLocationHierarchy($data);

        return DB::transaction(function () use ($user, $data): UserProfile {
            $profile = $this->commonProfile($user);
            $before = $profile->toArray();

            $profile->fill($data);
            $profile->completion_percentage = $this->completionCalculator->calculate(
                array_merge($profile->toArray(), $data),
                [
                    'phone_number', 'nationality_country_id', 'residence_country_id',
                    'city_id', 'job_title', 'bio', 'years_experience', 'preferred_language',
                ]
            );
            $profile->save();

            $this->auditLogger->log($user, 'profile.common.updated', $profile, $before, $profile->fresh()->toArray());

            return $profile->fresh(['nationalityCountry', 'residenceCountry', 'governorate', 'city']);
        });
    }

    public function startupOwnerProfile(User $user): StartupOwnerProfile
    {
        abort_unless($user->hasRole(UserRole::STARTUP_OWNER->value), 403, 'هذا الملف متاح لأصحاب المشاريع فقط.');

        return StartupOwnerProfile::query()->firstOrCreate(['user_id' => $user->id]);
    }

    public function updateStartupOwner(User $user, array $data): StartupOwnerProfile
    {
        return DB::transaction(function () use ($user, $data): StartupOwnerProfile {
            $profile = $this->startupOwnerProfile($user);
            $before = $profile->toArray();

            $profile->fill($data);
            $profile->completion_percentage = $this->completionCalculator->calculate(
                array_merge($profile->toArray(), $data),
                ['working_commitment', 'commitment_percentage', 'skills']
            );
            $profile->save();

            $this->auditLogger->log($user, 'profile.startup_owner.updated', $profile, $before, $profile->fresh()->toArray());

            return $profile->fresh();
        });
    }

    public function investorProfile(User $user): InvestorProfile
    {
        abort_unless($user->hasRole(UserRole::INVESTOR->value), 403, 'هذا الملف متاح للمستثمرين فقط.');

        return InvestorProfile::query()->firstOrCreate(['user_id' => $user->id]);
    }

    public function updateInvestor(User $user, array $data): InvestorProfile
    {
        return DB::transaction(function () use ($user, $data): InvestorProfile {
            $profile = $this->investorProfile($user);
            $before = $profile->toArray();

            $profile->fill($data);
            $profile->completion_percentage = $this->completionCalculator->calculate(
                array_merge($profile->toArray(), $data),
                ['investor_type', 'investor_bio', 'investment_years_experience', 'expertise_areas']
            );
            $profile->save();

            $this->auditLogger->log($user, 'profile.investor.updated', $profile, $before, $profile->fresh()->toArray());

            return $profile->fresh();
        });
    }

    private function validateLocationHierarchy(array $data): void
    {
        if (isset($data['governorate_id'], $data['residence_country_id'])) {
            $validGovernorate = Governorate::query()
                ->whereKey($data['governorate_id'])
                ->where('country_id', $data['residence_country_id'])
                ->exists();

            if (! $validGovernorate) {
                throw ValidationException::withMessages([
                    'governorate_id' => ['المحافظة لا تتبع دولة الإقامة المحددة.'],
                ]);
            }
        }

        if (isset($data['city_id'])) {
            $city = City::query()->find($data['city_id']);

            if ($city && isset($data['governorate_id']) && $city->governorate_id !== (int) $data['governorate_id']) {
                throw ValidationException::withMessages([
                    'city_id' => ['المدينة لا تتبع المحافظة المحددة.'],
                ]);
            }

            if ($city && isset($data['residence_country_id']) && $city->country_id !== (int) $data['residence_country_id']) {
                throw ValidationException::withMessages([
                    'city_id' => ['المدينة لا تتبع دولة الإقامة المحددة.'],
                ]);
            }
        }
    }
}
