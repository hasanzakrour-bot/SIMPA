<?php

declare(strict_types=1);
namespace Modules\DataRooms\Requests;
use Illuminate\Foundation\Http\FormRequest;
final class StoreDataRoomAccessRequest extends FormRequest { public function authorize(): bool{return $this->user()?->hasRole('investor')===true;} public function rules(): array{return ['message'=>['nullable','string','max:3000']];} }
