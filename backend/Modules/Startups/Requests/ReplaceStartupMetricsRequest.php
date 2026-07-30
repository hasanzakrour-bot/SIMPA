<?php

declare(strict_types=1);

namespace Modules\Startups\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Startups\Enums\StartupMetricKey;

final class ReplaceStartupMetricsRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return [
            'metrics'=>['required','array','max:50'],
            'metrics.*.metric_key'=>['required',Rule::enum(StartupMetricKey::class)],
            'metrics.*.label'=>['nullable','string','max:180'],
            'metrics.*.value'=>['required','numeric'],
            'metrics.*.unit'=>['nullable','string','max:40'],
            'metrics.*.period_start'=>['nullable','date'],
            'metrics.*.period_end'=>['nullable','date','after_or_equal:metrics.*.period_start'],
            'metrics.*.recorded_at'=>['required','date'],
            'metrics.*.is_public'=>['required','boolean'],
            'metrics.*.notes'=>['nullable','string','max:5000'],
        ];
    }
}
