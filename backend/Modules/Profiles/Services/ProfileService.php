<?php

declare(strict_types=1);

namespace Modules\Profiles\Services;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\AuditLogs\Services\AuditLogger;
use Modules\Locations\Models\City;
use Modules\Locations\Models\Governorate;
use Modules\Profiles\Models\InvestorProfile;
use Modules\Profiles\Models\StartupOwnerProfile;
use Modules\Profiles\Models\UserProfile;

final class ProfileService
{
    private const DIRECTORY_LOCATION_FIELDS = [
        'nationality_country_id',
        'residence_country_id',
        'governorate_id',
        'city_id',
    ];

    private const MANUAL_LOCATION_FIELDS = [
        'nationality_text',
        'residence_country_text',
        'region_text',
        'city_text',
    ];

    public function __construct(
        private readonly ProfileCompletionCalculator $completionCalculator,
        private readonly AuditLogger $auditLogger,
    ) {
    }

    public function commonProfile(User $user): UserProfile
    {
        return UserProfile::query()->firstOrCreate(
            ['user_id' => $user->id],
            ['preferred_language' => 'ar', 'location_input_mode' => 'manual']
        );
    }

    public function updateCommon(User $user, array $data): UserProfile
    {
        return DB::transaction(function () use ($user, $data): UserProfile {
            $profile = $this->commonProfile($user);
            $before = $profile->toArray();

            $data['location_input_mode'] = $this->resolveLocationInputMode($profile, $data);
            $data = $this->normalizeLocationPayload($data);

            $this->validateLocationHierarchy($data);

            $profile->fill($data);

            $completionData = array_merge($profile->toArray(), $data);
            $completionData['residence_location'] = $completionData['residence_country_id']
                ?? $completionData['residence_country_text']
                ?? null;
            $completionData['city_location'] = $completionData['city_id']
                ?? $completionData['city_text']
                ?? null;

            $profile->completion_percentage = $this->completionCalculator->calculate(
                $completionData,
                [
                    'phone_number', 'residence_location', 'city_location',
                    'job_title', 'bio', 'years_experience', 'preferred_language',
                ]
            );
            $profile->save();

            $this->auditLogger->log(
                $user,
                'profile.common.updated',
                $profile,
                $before,
                $profile->fresh()->toArray()
            );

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

    private function resolveLocationInputMode(UserProfile $profile, array $data): string
    {
        $requestedMode = $data['location_input_mode'] ?? null;

        if (in_array($requestedMode, ['manual', 'directory'], true)) {
            return $requestedMode;
        }

        if ($this->payloadContainsValue($data, self::DIRECTORY_LOCATION_FIELDS)) {
            return 'directory';
        }

        if ($this->payloadContainsValue($data, self::MANUAL_LOCATION_FIELDS)) {
            return 'manual';
        }

        return in_array($profile->location_input_mode, ['manual', 'directory'], true)
            ? $profile->location_input_mode
            : 'manual';
    }

    private function normalizeLocationPayload(array $data): array
    {
        if ($data['location_input_mode'] === 'manual') {
            foreach (self::DIRECTORY_LOCATION_FIELDS as $field) {
                $data[$field] = null;
            }

            return $data;
        }

        foreach (self::MANUAL_LOCATION_FIELDS as $field) {
            $data[$field] = null;
        }

        return $data;
    }

    private function payloadContainsValue(array $data, array $fields): bool
    {
        foreach ($fields as $field) {
            if (! array_key_exists($field, $data)) {
                continue;
            }

            $value = $data[$field];

            if (is_string($value) && trim($value) !== '') {
                return true;
            }

            if (! is_string($value) && $value !== null) {
                return true;
            }
        }

        return false;
    }

    private function validateLocationHierarchy(array $data): void
    {
        if (($data['location_input_mode'] ?? 'manual') !== 'directory') {
            return;
        }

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
