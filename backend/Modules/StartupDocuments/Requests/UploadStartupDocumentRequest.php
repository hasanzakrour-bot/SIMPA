<?php

declare(strict_types=1);

namespace Modules\StartupDocuments\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\StartupDocuments\Enums\DocumentPrivacyLevel;
use Modules\StartupDocuments\Enums\StartupDocumentType;

final class UploadStartupDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('startupProject')) === true;
    }

    public function rules(): array
    {
        return [
            'file' => [
                'required', 'file', 'max:20480',
                'mimes:pdf,ppt,pptx,doc,docx,xls,xlsx,jpg,jpeg,png,webp,mp4',
                'mimetypes:application/pdf,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,image/jpeg,image/png,image/webp,video/mp4',
            ],
            'type' => ['required', Rule::enum(StartupDocumentType::class)],
            'name' => ['required', 'string', 'max:190'],
            'description' => ['nullable', 'string', 'max:500'],
            'privacy_level' => ['required', Rule::enum(DocumentPrivacyLevel::class)],
            'requires_nda' => ['sometimes', 'boolean'],
            'is_downloadable' => ['sometimes', 'boolean'],
            'version' => ['sometimes', 'integer', 'between:1,999'],
        ];
    }
}
