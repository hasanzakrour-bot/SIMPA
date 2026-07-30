<?php

declare(strict_types=1);

namespace Modules\Matching\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Matching\Enums\MatchAlgorithm;

final class BrowseMatchesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('matches.view') === true;
    }

    public function rules(): array
    {
        return [
            'eligible' => ['sometimes', 'boolean'],
            'min_score' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'max_score' => ['nullable', 'numeric', 'min:0', 'max:100', 'gte:min_score'],
            'algorithm_version' => ['nullable', Rule::in(array_column(MatchAlgorithm::cases(), 'value'))],
            'startup_project_id' => ['nullable', 'integer', 'exists:startup_projects,id'],
            'investor_user_id' => ['nullable', 'integer', 'exists:users,id'],
            'sort' => ['nullable', Rule::in(['score', 'calculated_at', 'created_at'])],
            'direction' => ['nullable', Rule::in(['asc', 'desc'])],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
            'page' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
