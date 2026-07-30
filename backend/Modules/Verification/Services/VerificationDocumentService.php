<?php

declare(strict_types=1);

namespace Modules\Verification\Services;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\AuditLogs\Services\AuditLogger;
use Modules\Verification\Enums\VerificationDocumentType;
use Modules\Verification\Enums\VerificationStatus;
use Modules\Verification\Models\IdentityVerification;
use Modules\Verification\Models\VerificationDocument;

final class VerificationDocumentService
{
    public function __construct(private readonly AuditLogger $auditLogger)
    {
    }

    public function store(
        User $user,
        IdentityVerification $verification,
        VerificationDocumentType $documentType,
        UploadedFile $file,
    ): VerificationDocument {
        abort_unless($verification->user_id === $user->id, 403);
        abort_unless(
            in_array($verification->status, [VerificationStatus::NOT_SUBMITTED, VerificationStatus::CHANGES_REQUESTED], true),
            422,
            'لا يمكن تعديل مستندات طلب قيد المراجعة أو مكتمل.'
        );

        return DB::transaction(function () use ($user, $verification, $documentType, $file): VerificationDocument {
            $extension = mb_strtolower($file->getClientOriginalExtension());
            $storedName = Str::uuid()->toString() . '.' . $extension;
            $directory = "verifications/{$user->id}/{$verification->type->value}";
            $path = $file->storeAs($directory, $storedName, 'local');

            if ($path === false) {
                abort(500, 'تعذر تخزين المستند.');
            }

            $absolutePath = Storage::disk('local')->path($path);

            $document = VerificationDocument::query()->create([
                'verification_id' => $verification->id,
                'user_id' => $user->id,
                'document_type' => $documentType,
                'original_name' => $file->getClientOriginalName(),
                'stored_name' => $storedName,
                'disk' => 'local',
                'path' => $path,
                'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
                'size_bytes' => $file->getSize(),
                'checksum_sha256' => hash_file('sha256', $absolutePath),
                'version' => 1,
            ]);

            $this->auditLogger->log($user, 'verification.document.uploaded', $document, null, [
                'document_type' => $documentType->value,
                'size_bytes' => $document->size_bytes,
            ]);

            return $document;
        });
    }

    public function recordDownload(User $user, VerificationDocument $document): void
    {
        $this->auditLogger->log($user, 'verification.document.downloaded', $document, null, [
            'document_type' => $document->document_type->value,
            'original_name' => $document->original_name,
        ]);
    }

    public function delete(User $user, VerificationDocument $document): void
    {
        DB::transaction(function () use ($user, $document): void {
            Storage::disk($document->disk)->delete($document->path);
            $document->delete();
            $this->auditLogger->log($user, 'verification.document.deleted', $document);
        });
    }
}
