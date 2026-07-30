<?php

declare(strict_types=1);

namespace Modules\Startups\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Startups\Enums\LegalRegistrationStatus;
use Modules\Startups\Enums\OperatingScope;
use Modules\Startups\Enums\ProjectType;

final class UpdateStartupBasicRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('startupProject')) === true;
    }

    public function rules(): array
    {
        return [
            'name_ar' => ['sometimes', 'required', 'string', 'max:180'],
            'name_en' => ['sometimes', 'nullable', 'string', 'max:180'],
            'tagline' => ['sometimes', 'nullable', 'string', 'max:220'],
            'short_description' => ['sometimes', 'nullable', 'string', 'max:1000'],
            'detailed_description' => ['sometimes', 'nullable', 'string', 'max:20000'],
            'started_at' => ['sometimes', 'nullable', 'date', 'before_or_equal:today'],
            'project_type' => ['sometimes', Rule::enum(ProjectType::class)],
            'legal_registration_status' => ['sometimes', Rule::enum(LegalRegistrationStatus::class)],
            'legal_company_name' => ['sometimes', 'nullable', 'string', 'max:190'],
            'commercial_registration_number' => ['sometimes', 'nullable', 'string', 'max:120'],
            'website_url' => ['sometimes', 'nullable', 'url', 'max:255'],
            'pitch_video_url' => ['sometimes', 'nullable', 'url', 'max:255'],
            'pitch_video_duration_seconds' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:7200'],
            'presentation_language' => ['sometimes', 'string', Rule::in(['ar', 'en'])],
            'primary_category_id' => ['sometimes', 'nullable', 'integer', 'exists:startup_categories,id'],
            'category_ids' => ['sometimes', 'array', 'max:10'],
            'category_ids.*' => ['integer', 'distinct', 'exists:startup_categories,id'],
            'tags' => ['sometimes', 'array', 'max:15'],
            'tags.*' => ['string', 'max:80'],
            'country_id' => ['sometimes', 'nullable', 'integer', 'exists:countries,id'],
            'governorate_id' => ['sometimes', 'nullable', 'integer', 'exists:governorates,id'],
            'city_id' => ['sometimes', 'nullable', 'integer', 'exists:cities,id'],
            'operating_scope' => ['sometimes', Rule::enum(OperatingScope::class)],
            'physical_headquarters_required' => ['sometimes', 'boolean'],
            'remote_work_supported' => ['sometimes', 'boolean'],
            'headquarters_location' => ['sometimes', 'nullable', 'string', 'max:255'],
            'expansion_regions' => ['sometimes', 'nullable', 'string', 'max:5000'],
        ];
    }
}
