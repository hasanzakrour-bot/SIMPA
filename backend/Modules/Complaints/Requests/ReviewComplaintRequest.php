<?php

declare(strict_types=1);
namespace Modules\Complaints\Requests;
use Illuminate\Foundation\Http\FormRequest; use Illuminate\Validation\Rule; use Modules\Complaints\Enums\ComplaintStatus;
final class ReviewComplaintRequest extends FormRequest { public function authorize(): bool{return true;} public function rules(): array{return ['status'=>['required',Rule::in([ComplaintStatus::UNDER_REVIEW->value,ComplaintStatus::RESOLVED->value,ComplaintStatus::REJECTED->value])],'resolution'=>['nullable','required_if:status,resolved,rejected','string','max:10000'],'assigned_to_user_id'=>['nullable','integer','exists:users,id']];} }
