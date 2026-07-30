<?php

declare(strict_types=1);

namespace Modules\Startups\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Startups\Enums\PartnershipStatus;

final class ReplaceStartupPartnershipsRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return [
            'partnerships'=>['required','array','max:30'],
            'partnerships.*.partner_name'=>['required','string','max:180'],
            'partnerships.*.partner_type'=>['nullable','string','max:120'],
            'partnerships.*.status'=>['required',Rule::enum(PartnershipStatus::class)],
            'partnerships.*.website_url'=>['nullable','url','max:255'],
            'partnerships.*.started_at'=>['nullable','date'],
            'partnerships.*.ended_at'=>['nullable','date','after_or_equal:partnerships.*.started_at'],
            'partnerships.*.summary'=>['nullable','string','max:5000'],
            'partnerships.*.value_provided'=>['nullable','string','max:5000'],
            'partnerships.*.strategic_value'=>['nullable','string','max:5000'],
            'partnerships.*.is_public'=>['required','boolean'],
        ];
    }
}
