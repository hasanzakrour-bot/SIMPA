<?php

declare(strict_types=1);

namespace Modules\Support\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Support\Enums\SupportTicketCategory;
use Modules\Support\Enums\SupportTicketPriority;
use Modules\Support\Models\SupportTicket;

final class StoreSupportTicketRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->can('create', SupportTicket::class) === true; }
    public function rules(): array
    {
        return [
            'category' => ['required', Rule::enum(SupportTicketCategory::class)],
            'priority' => ['nullable', Rule::enum(SupportTicketPriority::class)],
            'subject' => ['required', 'string', 'min:5', 'max:190'],
            'message' => ['required', 'string', 'min:10', 'max:20000'],
        ];
    }
}
