<?php

declare(strict_types=1);

namespace Modules\Conversations\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class AuthorizeBroadcastChannelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'socket_id' => ['required', 'string', 'max:100', 'regex:/^[0-9]+\.[0-9]+$/'],
            'channel_name' => ['required', 'string', 'max:255', 'regex:/^private-(user|conversation|deal)\.[0-9]+$/'],
        ];
    }
}
