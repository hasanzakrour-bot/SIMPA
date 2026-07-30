<?php

declare(strict_types=1);

namespace Modules\Startups\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Startups\Enums\FinancialPeriodType;
use Modules\Startups\Enums\FinancialVisibility;

final class ReplaceStartupFinancialsRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return [
            'financials'=>['required','array','max:24'],
            'financials.*.period_type'=>['required',Rule::enum(FinancialPeriodType::class)],
            'financials.*.period_start'=>['required','date'],
            'financials.*.period_end'=>['required','date','after_or_equal:financials.*.period_start'],
            'financials.*.currency'=>['required','string','size:3'],
            'financials.*.revenue'=>['required','numeric','min:0'],
            'financials.*.cost_of_goods_sold'=>['nullable','numeric','min:0'],
            'financials.*.gross_profit'=>['nullable','numeric'],
            'financials.*.operating_expenses'=>['nullable','numeric','min:0'],
            'financials.*.net_profit_loss'=>['nullable','numeric'],
            'financials.*.cash_balance'=>['nullable','numeric'],
            'financials.*.burn_rate'=>['nullable','numeric','min:0'],
            'financials.*.runway_months'=>['nullable','integer','min:0','max:600'],
            'financials.*.cac'=>['nullable','numeric','min:0'],
            'financials.*.ltv'=>['nullable','numeric','min:0'],
            'financials.*.gross_margin'=>['nullable','numeric','min:-100','max:100'],
            'financials.*.visibility'=>['required',Rule::enum(FinancialVisibility::class)],
            'financials.*.source'=>['nullable','string','max:120'],
            'financials.*.is_audited'=>['required','boolean'],
            'financials.*.notes'=>['nullable','string','max:5000'],
        ];
    }
}
