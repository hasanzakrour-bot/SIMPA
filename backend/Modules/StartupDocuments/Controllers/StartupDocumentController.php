<?php

declare(strict_types=1);

namespace Modules\StartupDocuments\Controllers;

use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Modules\StartupDocuments\Models\StartupDocument;
use Modules\StartupDocuments\Requests\UploadStartupDocumentRequest;
use Modules\StartupDocuments\Resources\StartupDocumentResource;
use Modules\StartupDocuments\Services\StartupDocumentService;
use Modules\Startups\Models\StartupProject;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class StartupDocumentController extends Controller
{
    public function index(Request $request, StartupProject $startupProject): JsonResponse
    {
        $this->authorize('view', $startupProject);

        return ApiResponse::success(
            StartupDocumentResource::collection($startupProject->documents()->latest()->get()),
            'تم جلب ملفات المشروع.'
        );
    }

    public function store(
        UploadStartupDocumentRequest $request,
        StartupProject $startupProject,
        StartupDocumentService $service,
    ): JsonResponse {
        $document = $service->upload(
            $request->user(),
            $startupProject,
            $request->file('file'),
            $request->safe()->except('file')
        );

        return ApiResponse::success(new StartupDocumentResource($document), 'تم رفع الملف بأمان.', 201);
    }

    public function download(Request $request, StartupDocument $startupDocument): StreamedResponse
    {
        $startupDocument->loadMissing('project');
        $this->authorize('download', $startupDocument);

        abort_unless(Storage::disk($startupDocument->disk)->exists($startupDocument->path), 404);

        return Storage::disk($startupDocument->disk)->download(
            $startupDocument->path,
            $startupDocument->original_name,
            ['Content-Type' => $startupDocument->mime_type]
        );
    }

    public function destroy(
        Request $request,
        StartupDocument $startupDocument,
        StartupDocumentService $service,
    ): JsonResponse {
        $startupDocument->loadMissing('project');
        $this->authorize('delete', $startupDocument);
        $service->delete($request->user(), $startupDocument);

        return ApiResponse::success(null, 'تم حذف الملف.');
    }
}
