<?php

declare(strict_types=1);

namespace Modules\Profiles\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Locations\Models\City;
use Modules\Locations\Models\Country;
use Modules\Locations\Models\Governorate;
use Modules\Profiles\Enums\PreferredLanguage;

final class UserProfile extends Model
{
    protected $fillable = [
        'user_id', 'nationality_country_id', 'residence_country_id',
        'governorate_id', 'city_id', 'location_input_mode', 'nationality_text',
        'residence_country_text', 'region_text', 'city_text', 'postal_code',
        'avatar_path', 'phone_country_code', 'phone_number', 'general_address',
        'birth_date', 'job_title', 'bio', 'years_experience', 'linkedin_url',
        'website_url', 'preferred_language', 'communication_preferences',
        'completion_percentage', 'phone_verified_at',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'phone_verified_at' => 'datetime',
        'communication_preferences' => 'array',
        'preferred_language' => PreferredLanguage::class,
        'completion_percentage' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function nationalityCountry(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'nationality_country_id');
    }

    public function residenceCountry(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'residence_country_id');
    }

    public function governorate(): BelongsTo
    {
        return $this->belongsTo(Governorate::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }
}
