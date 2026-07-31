<?php

declare(strict_types=1);

namespace Modules\Startups\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class ReplaceStartupProjectLinksRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->can('update', $this->route('startupProject')) === true; }
    public function rules(): array
    {
        return [
            'links' => ['required', 'array', 'max:30'],
            'links.*.type' => ['required', Rule::in(['website', 'demo', 'app_store', 'social', 'video', 'repository', 'press', 'other'])],
            'links.*.title' => ['required', 'string', 'max:140'],
            'links.*.url' => ['required', 'url', 'max:2048'],
            'links.*.is_public' => ['sometimes', 'boolean'],
        ];
    }
}
