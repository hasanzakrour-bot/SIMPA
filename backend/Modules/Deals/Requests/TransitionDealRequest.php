<?php

declare(strict_types=1);
namespace Modules\Deals\Requests;
use Illuminate\Foundation\Http\FormRequest; use Illuminate\Validation\Rule; use Modules\Deals\Enums\DealStatus;
final class TransitionDealRequest extends FormRequest { public function authorize(): bool{return true;} public function rules(): array{return ['status'=>['required',Rule::enum(DealStatus::class)],'notes'=>['nullable','string','max:5000']];} }
