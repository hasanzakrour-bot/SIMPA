<?php

declare(strict_types=1);
namespace Modules\Meetings\Requests;
use Illuminate\Foundation\Http\FormRequest;
final class UpdateMeetingRequest extends FormRequest { public function authorize(): bool{return true;} public function rules(): array{return ['scheduled_at'=>['sometimes','date','after:now'],'duration_minutes'=>['sometimes','integer','between:15,480'],'meeting_url'=>['nullable','url','max:500'],'location'=>['nullable','string','max:500'],'agenda'=>['nullable','string','max:5000'],'summary'=>['nullable','string','max:10000'],'next_actions'=>['nullable','string','max:10000']];} }
