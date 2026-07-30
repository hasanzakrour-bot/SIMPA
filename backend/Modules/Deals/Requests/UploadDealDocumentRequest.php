<?php

declare(strict_types=1);
namespace Modules\Deals\Requests;
use Illuminate\Foundation\Http\FormRequest; use Illuminate\Validation\Rule; use Modules\Deals\Enums\DealDocumentType;
final class UploadDealDocumentRequest extends FormRequest { public function authorize(): bool{return true;} public function rules(): array{return ['type'=>['required',Rule::enum(DealDocumentType::class)],'file'=>['required','file','mimes:pdf,doc,docx,png,jpg,jpeg','max:20480'],'signed_at'=>['nullable','date']];} }
