<?php

declare(strict_types=1);

namespace Modules\Startups\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Startups\Enums\FundingAllocationCategory;

final class ReplaceFundingAllocationsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('startupProject')) === true;
    }

    public function rules(): array
    {
        return [
            'allocations' => ['required', 'array', 'min:1', 'max:20'],
            'allocations.*.category' => ['required', Rule::enum(FundingAllocationCategory::class)],
            'allocations.*.custom_label' => ['nullable', 'string', 'max:160'],
            'allocations.*.percentage' => ['required', 'numeric', 'between:0.01,100'],
        ];
    }
}
