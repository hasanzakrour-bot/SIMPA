<?php

declare(strict_types=1);

namespace Modules\Startups\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class ReplaceMilestonesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('startupProject')) === true;
    }

    public function rules(): array
    {
        return [
            'milestones' => ['required', 'array', 'max:50'],
            'milestones.*.title' => ['required', 'string', 'max:190'],
            'milestones.*.description' => ['nullable', 'string', 'max:5000'],
            'milestones.*.target_date' => ['nullable', 'date'],
            'milestones.*.completed_at' => ['nullable', 'date'],
            'milestones.*.is_completed' => ['required', 'boolean'],
            'milestones.*.sort_order' => ['nullable', 'integer', 'min:0', 'max:1000'],
        ];
    }
}
