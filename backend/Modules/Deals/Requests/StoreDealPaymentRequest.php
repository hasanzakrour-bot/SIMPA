<?php

declare(strict_types=1);
namespace Modules\Deals\Requests;
use Illuminate\Foundation\Http\FormRequest; use Illuminate\Validation\Rule; use Modules\Deals\Enums\DealPaymentStatus;
final class StoreDealPaymentRequest extends FormRequest { public function authorize(): bool{return true;} public function rules(): array{return ['amount'=>['required','numeric','min:0.01'],'currency'=>['required','string','size:3'],'status'=>['required',Rule::enum(DealPaymentStatus::class)],'reference'=>['nullable','string','max:255'],'paid_at'=>['nullable','date'],'notes'=>['nullable','string','max:3000']];} }
