<?php

declare(strict_types=1);
namespace Modules\InvestmentOffers\Requests;
use Illuminate\Foundation\Http\FormRequest; use Illuminate\Validation\Rule;
final class RespondOfferRequest extends FormRequest { public function authorize(): bool{return true;} public function rules(): array{return ['action'=>['required',Rule::in(['accepted','rejected','withdrawn'])],'notes'=>['nullable','string','max:3000']];} }
