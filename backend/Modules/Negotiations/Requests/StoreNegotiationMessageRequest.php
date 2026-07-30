<?php

declare(strict_types=1);
namespace Modules\Negotiations\Requests;
use Illuminate\Foundation\Http\FormRequest;
final class StoreNegotiationMessageRequest extends FormRequest { public function authorize(): bool{return true;} public function rules(): array{return ['body'=>['required','string','max:10000']];} }
