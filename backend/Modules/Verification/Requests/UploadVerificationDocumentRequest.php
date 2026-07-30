<?php

declare(strict_types=1);

namespace Modules\Verification\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Verification\Enums\VerificationDocumentType;

final class UploadVerificationDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'document_type' => ['required', Rule::enum(VerificationDocumentType::class)],
            'file' => [
                'required', 'file', 'max:10240',
                'mimetypes:application/pdf,image/jpeg,image/png',
                'extensions:pdf,jpg,jpeg,png',
            ],
        ];
    }
}
