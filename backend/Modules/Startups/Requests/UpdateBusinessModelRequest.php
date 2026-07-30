<?php

declare(strict_types=1);

namespace Modules\Startups\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class UpdateBusinessModelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('startupProject')) === true;
    }

    public function rules(): array
    {
        return [
            'revenue_model' => ['sometimes', 'nullable', 'string', 'max:180'],
            'revenue_sources' => ['sometimes', 'nullable', 'string', 'max:10000'],
            'pricing_summary' => ['sometimes', 'nullable', 'string', 'max:10000'],
            'monthly_revenue' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'annual_revenue' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'monthly_expenses' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'burn_rate' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'runway_months' => ['sometimes', 'nullable', 'integer', 'between:0,600'],
            'financials_private' => ['sometimes', 'boolean'],
        ];
    }
}
