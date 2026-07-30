<?php

declare(strict_types=1);
namespace Modules\DataRooms\Requests;
use Illuminate\Foundation\Http\FormRequest;
final class UploadDataRoomFileRequest extends FormRequest { public function authorize(): bool{return true;} public function rules(): array{return ['file'=>['required','file','mimes:pdf,doc,docx,xls,xlsx,csv,png,jpg,jpeg,ppt,pptx','max:25600'],'download_allowed'=>['sometimes','boolean'],'nda_required'=>['sometimes','boolean']];} }
