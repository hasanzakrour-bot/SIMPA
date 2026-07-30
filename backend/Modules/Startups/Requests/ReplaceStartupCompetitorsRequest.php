<?php

declare(strict_types=1);

namespace Modules\Startups\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Startups\Enums\CompetitorType;

final class ReplaceStartupCompetitorsRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return [
            'competitors'=>['required','array','max:30'],
            'competitors.*.name'=>['required','string','max:180'],
            'competitors.*.competitor_type'=>['required',Rule::enum(CompetitorType::class)],
            'competitors.*.website_url'=>['nullable','url','max:255'],
            'competitors.*.strengths'=>['nullable','string','max:5000'],
            'competitors.*.weaknesses'=>['nullable','string','max:5000'],
            'competitors.*.differentiation'=>['nullable','string','max:5000'],
            'competitors.*.estimated_market_share'=>['nullable','numeric','min:0','max:100'],
            'competitors.*.is_public'=>['required','boolean'],
            'competitors.*.sort_order'=>['nullable','integer','min:0','max:1000'],
        ];
    }
}
