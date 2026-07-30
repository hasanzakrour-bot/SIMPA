<?php

declare(strict_types=1);

namespace Modules\Startups\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Startups\Enums\StartupStage;

final class UpdateTractionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('startupProject')) === true;
    }

    public function rules(): array
    {
        return [
            'stage' => ['sometimes', Rule::enum(StartupStage::class)],
            'completion_percentage' => ['sometimes', 'integer', 'between:0,100'],
            'completed_work' => ['sometimes', 'nullable', 'string', 'max:20000'],
            'remaining_work' => ['sometimes', 'nullable', 'string', 'max:20000'],
            'expected_launch_date' => ['sometimes', 'nullable', 'date'],
            'registered_users' => ['sometimes', 'integer', 'min:0'],
            'monthly_active_users' => ['sometimes', 'integer', 'min:0'],
            'paying_customers' => ['sometimes', 'integer', 'min:0'],
            'growth_rate' => ['sometimes', 'nullable', 'numeric', 'between:-100,9999.99'],
            'retention_rate' => ['sometimes', 'nullable', 'numeric', 'between:0,100'],
            'churn_rate' => ['sometimes', 'nullable', 'numeric', 'between:0,100'],
            'downloads_count' => ['sometimes', 'integer', 'min:0'],
            'transactions_count' => ['sometimes', 'integer', 'min:0'],
        ];
    }
}
