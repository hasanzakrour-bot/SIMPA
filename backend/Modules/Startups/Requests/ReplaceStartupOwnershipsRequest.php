<?php

declare(strict_types=1);

namespace Modules\Startups\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Modules\Startups\Enums\OwnershipHolderType;

final class ReplaceStartupOwnershipsRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return [
            'ownerships'=>['required','array','min:1','max:100'],
            'ownerships.*.holder_user_id'=>['nullable','integer','exists:users,id'],
            'ownerships.*.holder_name'=>['required','string','max:180'],
            'ownerships.*.holder_type'=>['required',Rule::enum(OwnershipHolderType::class)],
            'ownerships.*.ownership_percentage'=>['required','numeric','gt:0','max:100'],
            'ownerships.*.shares_count'=>['nullable','integer','min:0'],
            'ownerships.*.share_class'=>['nullable','string','max:80'],
            'ownerships.*.has_voting_rights'=>['required','boolean'],
            'ownerships.*.has_board_seat'=>['required','boolean'],
            'ownerships.*.acquired_at'=>['nullable','date'],
            'ownerships.*.notes'=>['nullable','string','max:5000'],
        ];
    }
    public function after(): array
    {
        return [function (Validator $validator): void {
            $total = collect($this->input('ownerships', []))->sum(fn (array $row): float => (float) ($row['ownership_percentage'] ?? 0));
            if (abs($total - 100.0) > 0.001) {
                $validator->errors()->add('ownerships', 'يجب أن يساوي مجموع نسب الملكية 100%.');
            }
        }];
    }
}
