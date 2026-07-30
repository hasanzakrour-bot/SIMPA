<?php

declare(strict_types=1);
namespace Modules\Complaints\Requests;
use Illuminate\Foundation\Http\FormRequest; use Illuminate\Validation\Rule; use Modules\Complaints\Enums\ComplaintType;
final class StoreComplaintRequest extends FormRequest { public function authorize(): bool{return true;} public function rules(): array{return ['type'=>['required',Rule::enum(ComplaintType::class)],'subject_type'=>['nullable','string','max:150'],'subject_id'=>['nullable','integer','min:1'],'title'=>['required','string','max:255'],'description'=>['required','string','max:10000']];} }
