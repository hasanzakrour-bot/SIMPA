<?php

declare(strict_types=1);
namespace Modules\DataRooms\Requests;
use Illuminate\Foundation\Http\FormRequest;
final class StoreDataRoomFolderRequest extends FormRequest { public function authorize(): bool{return true;} public function rules(): array{return ['name'=>['required','string','max:150'],'parent_id'=>['nullable','integer','exists:data_room_folders,id'],'sort_order'=>['nullable','integer','min:0']];} }
