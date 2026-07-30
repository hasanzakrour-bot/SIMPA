<?php

declare(strict_types=1);
namespace Modules\Conversations\Requests;
use Illuminate\Foundation\Http\FormRequest;
final class StoreMessageRequest extends FormRequest { public function authorize(): bool{return true;} public function rules(): array{return ['body'=>['nullable','required_without:attachment','string','max:10000'],'attachment'=>['nullable','required_without:body','file','mimes:pdf,doc,docx,xls,xlsx,csv,png,jpg,jpeg,ppt,pptx','max:15360']];} }
