<?php

declare(strict_types=1);
namespace Modules\Meetings\Requests;
use Illuminate\Foundation\Http\FormRequest; use Illuminate\Validation\Rule;
final class RespondMeetingRequest extends FormRequest { public function authorize(): bool{return true;} public function rules(): array{return ['response'=>['required',Rule::in(['accepted','rejected'])]];} }
