<?php

declare(strict_types=1);

namespace Modules\Startups\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Startups\Enums\CustomerType;

final class UpdateMarketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('startupProject')) === true;
    }

    public function rules(): array
    {
        return [
            'customer_type' => ['sometimes', 'nullable', Rule::enum(CustomerType::class)],
            'target_audience' => ['sometimes', 'nullable', 'string', 'max:15000'],
            'target_market_summary' => ['sometimes', 'nullable', 'string', 'max:15000'],
            'international_expansion' => ['sometimes', 'boolean'],
            'tam' => ['sometimes', 'nullable', 'numeric', 'min:0', 'max:9999999999999999.99'],
            'sam' => ['sometimes', 'nullable', 'numeric', 'min:0', 'max:9999999999999999.99'],
            'som' => ['sometimes', 'nullable', 'numeric', 'min:0', 'max:9999999999999999.99'],
            'go_to_market_strategy' => ['sometimes', 'nullable', 'string', 'max:20000'],
            'customer_acquisition_channels' => ['sometimes', 'nullable', 'string', 'max:10000'],
        ];
    }
}
