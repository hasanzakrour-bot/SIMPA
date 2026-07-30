<?php

declare(strict_types=1);

namespace Modules\Auth\Requests;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

final class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'role' => [
                'required',
                Rule::in([
                    UserRole::STARTUP_OWNER->value,
                    UserRole::INVESTOR->value,
                ]),
            ],
            'device_name' => ['nullable', 'string', 'max:100'],
        ];
    }
}
