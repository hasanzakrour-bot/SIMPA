<?php

declare(strict_types=1);
namespace Modules\DataRooms\Requests;
use Illuminate\Foundation\Http\FormRequest; use Illuminate\Validation\Rule;
final class RespondDataRoomAccessRequest extends FormRequest { public function authorize(): bool{return true;} public function rules(): array{return ['action'=>['required',Rule::in(['approved','rejected','revoked'])],'can_download'=>['sometimes','boolean'],'expires_at'=>['nullable','date','after:now']];} }
