<?php

declare(strict_types=1);

namespace Modules\Support\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class StoreSupportMessageRequest extends FormRequest
{
    public function authorize(): bool { return $this->user() !== null; }
    public function rules(): array
    {
        return [
            'body' => ['required', 'string', 'min:1', 'max:20000'],
            'is_internal' => ['sometimes', 'boolean'],
        ];
    }
}
