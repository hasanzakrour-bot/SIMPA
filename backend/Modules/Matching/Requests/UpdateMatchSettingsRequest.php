<?php

declare(strict_types=1);

namespace Modules\Matching\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Modules\Matching\Enums\MatchCriterion;

final class UpdateMatchSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('matches.manage-settings') === true;
    }

    public function rules(): array
    {
        return [
            'settings' => ['required', 'array', 'size:9'],
            'settings.*.key' => [
                'required', 'string', 'distinct',
                Rule::in(array_column(MatchCriterion::cases(), 'value')),
            ],
            'settings.*.weight' => ['required', 'numeric', 'min:0', 'max:100'],
            'settings.*.is_enabled' => ['sometimes', 'boolean'],
            'settings.*.configuration' => ['nullable', 'array'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $settings = $this->input('settings', []);
            $enabledWeight = 0.0;
            foreach ($settings as $setting) {
                if (($setting['is_enabled'] ?? true) === true) {
                    $enabledWeight += (float) ($setting['weight'] ?? 0);
                }
            }

            if (abs($enabledWeight - 100.0) > 0.001) {
                $validator->errors()->add(
                    'settings',
                    'يجب أن يساوي مجموع أوزان المعايير المفعلة 100%.'
                );
            }
        });
    }
}
