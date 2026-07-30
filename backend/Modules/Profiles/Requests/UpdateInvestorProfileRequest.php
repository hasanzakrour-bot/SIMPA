<?php

declare(strict_types=1);

namespace Modules\Profiles\Requests;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Profiles\Enums\InvestorType;

final class UpdateInvestorProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole(UserRole::INVESTOR->value) === true;
    }

    public function rules(): array
    {
        return [
            'investor_type' => ['nullable', Rule::enum(InvestorType::class)],
            'investor_bio' => ['nullable', 'string', 'max:3000'],
            'investment_years_experience' => ['nullable', 'integer', 'min:0', 'max:80'],
            'expertise_areas' => ['nullable', 'array', 'max:50'],
            'expertise_areas.*' => ['string', 'max:120'],
            'languages' => ['nullable', 'array', 'max:20'],
            'languages.*' => ['string', 'max:50'],
            'total_investment_capacity' => ['nullable', 'numeric', 'min:0', 'max:9999999999999999.99'],
            'capacity_currency' => ['nullable', 'string', 'size:3'],
            'represents_organization' => ['nullable', 'boolean'],
        ];
    }
}
