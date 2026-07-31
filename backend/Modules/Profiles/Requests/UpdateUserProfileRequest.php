<?php

declare(strict_types=1);

namespace Modules\Profiles\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Profiles\Enums\PreferredLanguage;

final class UpdateUserProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'location_input_mode' => ['nullable', Rule::in(['manual', 'directory'])],
            'nationality_country_id' => ['nullable', 'integer', 'exists:countries,id'],
            'residence_country_id' => ['nullable', 'integer', 'exists:countries,id'],
            'governorate_id' => ['nullable', 'integer', 'exists:governorates,id'],
            'city_id' => ['nullable', 'integer', 'exists:cities,id'],
            'nationality_text' => ['nullable', 'string', 'max:120'],
            'residence_country_text' => ['nullable', 'string', 'max:120'],
            'region_text' => ['nullable', 'string', 'max:160'],
            'city_text' => ['nullable', 'string', 'max:160'],
            'postal_code' => ['nullable', 'string', 'max:32'],
            'phone_country_code' => ['nullable', 'string', 'max:12'],
            'phone_number' => ['nullable', 'string', 'regex:/^[0-9+()\-\s]{6,32}$/'],
            'general_address' => ['nullable', 'string', 'max:255'],
            'birth_date' => ['nullable', 'date', 'before:today'],
            'job_title' => ['nullable', 'string', 'max:120'],
            'bio' => ['nullable', 'string', 'max:3000'],
            'years_experience' => ['nullable', 'integer', 'min:0', 'max:80'],
            'linkedin_url' => ['nullable', 'url', 'max:500'],
            'website_url' => ['nullable', 'url', 'max:500'],
            'preferred_language' => ['nullable', Rule::enum(PreferredLanguage::class)],
            'communication_preferences' => ['nullable', 'array'],
            'communication_preferences.email' => ['sometimes', 'boolean'],
            'communication_preferences.phone' => ['sometimes', 'boolean'],
            'communication_preferences.in_app' => ['sometimes', 'boolean'],
        ];
    }
}
