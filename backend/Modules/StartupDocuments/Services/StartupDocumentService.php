<?php

declare(strict_types=1);

namespace Modules\StartupDocuments\Services;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Modules\AuditLogs\Services\AuditLogger;
use Modules\StartupDocuments\Models\StartupDocument;
use Modules\Startups\Models\StartupProject;

final class StartupDocumentService
{
    public function __construct(private readonly AuditLogger $auditLogger)
    {
    }

    public function upload(User $user, StartupProject $project, UploadedFile $file, array $data): StartupDocument
    {
        abort_unless($project->owner_user_id === $user->id, 403);

        if (! $project->status->isEditableByOwner()) {
            throw ValidationException::withMessages([
                'project' => ['لا يمكن رفع ملفات للمشروع في حالته الحالية.'],
            ]);
        }

        $disk = 'local';
        $path = $file->store("private/startup-documents/{$project->id}", $disk);

        try {
            return DB::transaction(function () use ($user, $project, $file, $data, $disk, $path): StartupDocument {
                $document = StartupDocument::query()->create([
                    'startup_project_id' => $project->id,
                    'uploader_user_id' => $user->id,
                    'type' => $data['type'],
                    'name' => $data['name'],
                    'original_name' => $file->getClientOriginalName(),
                    'description' => $data['description'] ?? null,
                    'disk' => $disk,
                    'path' => $path,
                    'mime_type' => $file->getMimeType() ?: $file->getClientMimeType(),
                    'size_bytes' => $file->getSize(),
                    'privacy_level' => $data['privacy_level'],
                    'requires_nda' => $data['requires_nda'] ?? false,
                    'is_downloadable' => $data['is_downloadable'] ?? true,
                    'version' => $data['version'] ?? 1,
                    'checksum_sha256' => hash_file('sha256', $file->getRealPath()),
                ]);

                $this->auditLogger->log($user, 'startup.document.uploaded', $document);

                return $document->fresh(['project', 'uploader']);
            });
        } catch (\Throwable $exception) {
            Storage::disk($disk)->delete($path);
            throw $exception;
        }
    }

    public function delete(User $user, StartupDocument $document): void
    {
        abort_unless($document->project->owner_user_id === $user->id, 403);
        abort_unless($document->project->status->isEditableByOwner(), 422);

        DB::transaction(function () use ($user, $document): void {
            $this->auditLogger->log($user, 'startup.document.deleted', $document, $document->toArray());
            $document->delete();
            Storage::disk($document->disk)->delete($document->path);
        });
    }
}
