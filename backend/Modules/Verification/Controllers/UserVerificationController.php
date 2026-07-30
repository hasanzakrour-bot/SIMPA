<?php

declare(strict_types=1);

namespace Modules\Verification\Controllers;

use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Modules\Verification\Enums\VerificationDocumentType;
use Modules\Verification\Enums\VerificationType;
use Modules\Verification\Models\VerificationDocument;
use Modules\Verification\Requests\SubmitVerificationRequest;
use Modules\Verification\Requests\UploadVerificationDocumentRequest;
use Modules\Verification\Resources\IdentityVerificationResource;
use Modules\Verification\Resources\VerificationDocumentResource;
use Modules\Verification\Services\VerificationDocumentService;
use Modules\Verification\Services\VerificationService;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class UserVerificationController extends Controller
{
    public function __construct(
        private readonly VerificationService $verificationService,
        private readonly VerificationDocumentService $documentService,
    ) {
    }

    public function show(Request $request, VerificationType $type): JsonResponse
    {
        $verification = $this->verificationService->getOrCreate($request->user(), $type);
        $this->authorize('view', $verification);

        return ApiResponse::success(
            new IdentityVerificationResource($verification->load('documents')),
            'تم جلب طلب التحقق.'
        );
    }

    public function upload(
        UploadVerificationDocumentRequest $request,
        VerificationType $type,
    ): JsonResponse {
        $verification = $this->verificationService->getOrCreate($request->user(), $type);
        $this->authorize('submit', $verification);

        $document = $this->documentService->store(
            $request->user(),
            $verification,
            VerificationDocumentType::from($request->validated('document_type')),
            $request->file('file')
        );

        return ApiResponse::success(
            new VerificationDocumentResource($document),
            'تم رفع المستند بصورة آمنة.',
            201
        );
    }

    public function submit(SubmitVerificationRequest $request, VerificationType $type): JsonResponse
    {
        $verification = $this->verificationService->getOrCreate($request->user(), $type);
        $this->authorize('submit', $verification);

        return ApiResponse::success(
            new IdentityVerificationResource(
                $this->verificationService->submit(
                    $request->user(),
                    $verification,
                    $request->validated('metadata', [])
                )
            ),
            'تم إرسال طلب التحقق للمراجعة.'
        );
    }

    public function download(Request $request, VerificationDocument $document): StreamedResponse
    {
        $this->authorize('view', $document);

        abort_unless(Storage::disk($document->disk)->exists($document->path), 404);
        $this->documentService->recordDownload($request->user(), $document);

        return Storage::disk($document->disk)->download(
            $document->path,
            $document->original_name,
            ['Content-Type' => $document->mime_type]
        );
    }

    public function destroy(Request $request, VerificationDocument $document): JsonResponse
    {
        $document->load('verification');
        $this->authorize('delete', $document);
        $this->documentService->delete($request->user(), $document);

        return ApiResponse::success(null, 'تم حذف المستند.');
    }
}
