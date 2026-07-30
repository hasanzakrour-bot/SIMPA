<?php

declare(strict_types=1);

namespace Modules\Startups\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class UpdateProblemSolutionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('startupProject')) === true;
    }

    public function rules(): array
    {
        return [
            'problem_statement' => ['sometimes', 'nullable', 'string', 'max:20000'],
            'problem_audience' => ['sometimes', 'nullable', 'string', 'max:10000'],
            'problem_size' => ['sometimes', 'nullable', 'string', 'max:10000'],
            'solution_description' => ['sometimes', 'nullable', 'string', 'max:20000'],
            'solution_workflow' => ['sometimes', 'nullable', 'string', 'max:20000'],
            'value_proposition' => ['sometimes', 'nullable', 'string', 'max:10000'],
            'competitive_advantage' => ['sometimes', 'nullable', 'string', 'max:10000'],
            'defensibility' => ['sometimes', 'nullable', 'string', 'max:10000'],
            'current_alternatives' => ['sometimes', 'nullable', 'string', 'max:10000'],
            'impact_summary' => ['sometimes', 'nullable', 'string', 'max:10000'],
        ];
    }
}
