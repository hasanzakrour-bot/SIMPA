<?php

declare(strict_types=1);

namespace Modules\Startups\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Startups\Enums\FundingRoundType;
use Modules\Startups\Enums\StartupStage;

final class BrowsePublishedStartupsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:120'],
            'category_id' => ['nullable', 'integer', 'exists:startup_categories,id'],
            'country_id' => ['nullable', 'integer', 'exists:countries,id'],
            'stage' => ['nullable', Rule::enum(StartupStage::class)],
            'round_type' => ['nullable', Rule::enum(FundingRoundType::class)],
            'min_amount' => ['nullable', 'numeric', 'min:0'],
            'max_amount' => ['nullable', 'numeric', 'gte:min_amount'],
            'sort' => ['nullable', Rule::in(['newest', 'oldest', 'amount_asc', 'amount_desc'])],
            'per_page' => ['nullable', 'integer', 'between:1,50'],
        ];
    }
}
