<?php

declare(strict_types=1);
namespace Modules\Conversations\Requests;
use Illuminate\Foundation\Http\FormRequest;
final class StoreConversationRequest extends FormRequest { public function authorize(): bool{return true;} public function rules(): array{return ['startup_project_id'=>['nullable','integer','exists:startup_projects,id'],'deal_id'=>['nullable','integer','exists:deals,id'],'participant_user_ids'=>['required','array','min:1','max:20'],'participant_user_ids.*'=>['integer','distinct','exists:users,id'],'message'=>['nullable','string','max:10000']];} }
