<?php

declare(strict_types=1);

namespace Modules\Startups\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Startups\Enums\MarketEntryType;

final class ReplaceStartupMarketsRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return [
            'markets'=>['required','array','max:30'],
            'markets.*.country_id'=>['nullable','integer','exists:countries,id'],
            'markets.*.governorate_id'=>['nullable','integer','exists:governorates,id'],
            'markets.*.city_id'=>['nullable','integer','exists:cities,id'],
            'markets.*.market_name'=>['required','string','max:180'],
            'markets.*.entry_type'=>['required',Rule::enum(MarketEntryType::class)],
            'markets.*.customer_segment'=>['nullable','string','max:180'],
            'markets.*.estimated_size'=>['nullable','numeric','min:0'],
            'markets.*.currency'=>['nullable','string','size:3'],
            'markets.*.priority'=>['required','integer','min:1','max:10'],
            'markets.*.entry_strategy'=>['nullable','string','max:5000'],
            'markets.*.status'=>['nullable','string','max:80'],
            'markets.*.is_public'=>['required','boolean'],
        ];
    }
}
