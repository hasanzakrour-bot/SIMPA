<?php

declare(strict_types=1);

namespace Modules\Startups\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Startups\Enums\ProjectType;

final class StoreStartupProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('startups.create') === true;
    }

    public function rules(): array
    {
        return [
            'name_ar' => ['required', 'string', 'max:180'],
            'name_en' => ['nullable', 'string', 'max:180'],
            'project_type' => ['required', Rule::enum(ProjectType::class)],
            'primary_category_id' => ['nullable', 'integer', 'exists:startup_categories,id'],
            'category_ids' => ['sometimes', 'array', 'max:10'],
            'category_ids.*' => ['integer', 'distinct', 'exists:startup_categories,id'],
            'tags' => ['sometimes', 'array', 'max:15'],
            'tags.*' => ['string', 'max:80'],
            'short_description' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
