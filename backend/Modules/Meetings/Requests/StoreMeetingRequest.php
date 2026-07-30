<?php

declare(strict_types=1);
namespace Modules\Meetings\Requests;
use Illuminate\Foundation\Http\FormRequest; use Illuminate\Validation\Rule; use Modules\Meetings\Enums\MeetingType;
final class StoreMeetingRequest extends FormRequest { public function authorize(): bool{return true;} public function rules(): array{return ['startup_project_id'=>['nullable','integer','exists:startup_projects,id'],'deal_id'=>['nullable','integer','exists:deals,id'],'participant_user_ids'=>['required','array','min:1','max:20'],'participant_user_ids.*'=>['integer','distinct','exists:users,id'],'type'=>['required',Rule::enum(MeetingType::class)],'scheduled_at'=>['required','date','after:now'],'duration_minutes'=>['required','integer','between:15,480'],'meeting_url'=>['nullable','url','max:500'],'location'=>['nullable','string','max:500'],'agenda'=>['nullable','string','max:5000']];} }
