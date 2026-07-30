<?php

declare(strict_types=1);
namespace Modules\Interests\Requests;
use Illuminate\Foundation\Http\FormRequest; use Illuminate\Validation\Rule;
final class RespondInterestRequest extends FormRequest { public function authorize(): bool{return true;} public function rules(): array{return ['action'=>['required',Rule::in(['accepted','rejected'])],'response_message'=>['nullable','string','max:3000']];} }
