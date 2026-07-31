<?php

declare(strict_types=1);

namespace Modules\Support\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Support\Enums\SupportTicketPriority;
use Modules\Support\Enums\SupportTicketStatus;

final class ManageSupportTicketRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->can('support.tickets.manage') === true; }
    public function rules(): array
    {
        return [
            'assigned_to_user_id' => ['sometimes', 'nullable', 'integer', 'exists:users,id'],
            'status' => ['sometimes', Rule::enum(SupportTicketStatus::class)],
            'priority' => ['sometimes', Rule::enum(SupportTicketPriority::class)],
        ];
    }
}
