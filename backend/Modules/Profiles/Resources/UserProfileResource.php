<?php

declare(strict_types=1);

namespace Modules\Profiles\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class UserProfileResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'avatar_path' => $this->avatar_path,
            'phone_country_code' => $this->phone_country_code,
            'phone_number' => $this->phone_number,
            'location_input_mode' => $this->location_input_mode ?? 'manual',
            'nationality_country_id' => $this->nationality_country_id,
            'residence_country_id' => $this->residence_country_id,
            'governorate_id' => $this->governorate_id,
            'city_id' => $this->city_id,
            'nationality_text' => $this->nationality_text,
            'residence_country_text' => $this->residence_country_text,
            'region_text' => $this->region_text,
            'city_text' => $this->city_text,
            'postal_code' => $this->postal_code,
            'general_address' => $this->general_address,
            'birth_date' => $this->birth_date?->toDateString(),
            'job_title' => $this->job_title,
            'bio' => $this->bio,
            'years_experience' => $this->years_experience,
            'linkedin_url' => $this->linkedin_url,
            'website_url' => $this->website_url,
            'preferred_language' => $this->preferred_language?->value ?? $this->preferred_language,
            'communication_preferences' => $this->communication_preferences,
            'completion_percentage' => $this->completion_percentage,
            'phone_verified_at' => $this->phone_verified_at?->toISOString(),
        ];
    }
}
