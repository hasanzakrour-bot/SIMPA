<?php

declare(strict_types=1);

namespace Modules\Startups\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Startups\Enums\FundingRoundType;

final class UpdateFundingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('startupProject')) === true;
    }

    public function rules(): array
    {
        return [
            'amount_requested' => ['required', 'numeric', 'min:1'],
            'currency' => ['required', 'string', 'size:3', 'regex:/^[A-Z]{3}$/'],
            'minimum_investment' => ['nullable', 'numeric', 'min:1', 'lte:amount_requested'],
            'maximum_investment' => ['nullable', 'numeric', 'gte:minimum_investment', 'lte:amount_requested'],
            'round_type' => ['required', Rule::enum(FundingRoundType::class)],
            'equity_offered_percentage' => ['nullable', 'numeric', 'between:0.01,100'],
            'equity_negotiable' => ['required', 'boolean'],
            'minimum_equity_percentage' => ['nullable', 'numeric', 'between:0.01,100'],
            'maximum_equity_percentage' => ['nullable', 'numeric', 'between:0.01,100', 'gte:minimum_equity_percentage'],
            'pre_money_valuation' => ['nullable', 'numeric', 'min:0'],
            'post_money_valuation' => ['nullable', 'numeric', 'min:0', 'gte:pre_money_valuation'],
            'has_existing_investors' => ['sometimes', 'boolean'],
            'previously_raised_amount' => ['sometimes', 'numeric', 'min:0'],
            'distributed_equity_percentage' => ['sometimes', 'numeric', 'between:0,100'],
            'fundraising_deadline' => ['nullable', 'date', 'after:today'],
            'accepts_multiple_investors' => ['sometimes', 'boolean'],
            'maximum_investors' => ['nullable', 'integer', 'between:1,100'],
            'strategic_investor_required' => ['sometimes', 'boolean'],
            'accepts_foreign_investors' => ['sometimes', 'boolean'],
            'support_needed' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
