<?php

declare(strict_types=1);

namespace Modules\Verification\Services;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\AuditLogs\Services\AuditLogger;
use Modules\Verification\Enums\VerificationStatus;
use Modules\Verification\Enums\VerificationType;
use Modules\Verification\Events\VerificationReviewed;
use Modules\Verification\Events\VerificationSubmitted;
use Modules\Verification\Models\IdentityVerification;

final class VerificationService
{
    public function __construct(private readonly AuditLogger $auditLogger)
    {
    }

    public function getOrCreate(User $user, VerificationType $type): IdentityVerification
    {
        $this->assertTypeAllowed($user, $type);

        return IdentityVerification::query()->firstOrCreate(
            ['user_id' => $user->id, 'type' => $type],
            ['status' => VerificationStatus::NOT_SUBMITTED]
        );
    }

    public function submit(User $user, IdentityVerification $verification, array $metadata = []): IdentityVerification
    {
        abort_unless($verification->user_id === $user->id, 403);

        if (! in_array($verification->status, [VerificationStatus::NOT_SUBMITTED, VerificationStatus::CHANGES_REQUESTED], true)) {
            throw ValidationException::withMessages([
                'verification' => ['لا يمكن إرسال طلب التحقق في حالته الحالية.'],
            ]);
        }

        if (! $verification->documents()->exists()) {
            throw ValidationException::withMessages([
                'documents' => ['يجب رفع مستند واحد على الأقل قبل إرسال طلب التحقق.'],
            ]);
        }

        $verification = DB::transaction(function () use ($user, $verification, $metadata): IdentityVerification {
            $before = $verification->toArray();
            $verification->forceFill([
                'status' => VerificationStatus::PENDING,
                'metadata' => $metadata,
                'submitted_at' => now(),
                'reviewer_id' => null,
                'reviewed_at' => null,
                'requested_changes' => null,
                'rejection_reason' => null,
            ])->save();

            $this->auditLogger->log($user, 'verification.submitted', $verification, $before, $verification->fresh()->toArray());

            return $verification->fresh(['documents']);
        });

        VerificationSubmitted::dispatch($verification);

        return $verification;
    }

    public function review(User $reviewer, IdentityVerification $verification, array $data): IdentityVerification
    {
        if (! in_array($verification->status, [VerificationStatus::PENDING, VerificationStatus::UNDER_REVIEW], true)) {
            throw ValidationException::withMessages([
                'verification' => ['لا يمكن مراجعة الطلب في حالته الحالية.'],
            ]);
        }

        $verification = DB::transaction(function () use ($reviewer, $verification, $data): IdentityVerification {
            $before = $verification->toArray();
            $status = VerificationStatus::from($data['status']);

            $verification->forceFill([
                'status' => $status,
                'reviewer_id' => $reviewer->id,
                'reviewed_at' => now(),
                'requested_changes' => $data['requested_changes'] ?? null,
                'rejection_reason' => $data['rejection_reason'] ?? null,
                'expires_at' => $data['expires_at'] ?? null,
            ])->save();

            $this->auditLogger->log($reviewer, 'verification.reviewed', $verification, $before, $verification->fresh()->toArray());

            return $verification->fresh(['documents', 'reviewer', 'user']);
        });

        VerificationReviewed::dispatch($verification);

        return $verification;
    }

    private function assertTypeAllowed(User $user, VerificationType $type): void
    {
        $allowed = match ($type) {
            VerificationType::IDENTITY => true,
            VerificationType::STARTUP_OWNER => $user->hasRole(UserRole::STARTUP_OWNER->value),
            VerificationType::INVESTOR, VerificationType::ORGANIZATION => $user->hasRole(UserRole::INVESTOR->value),
        };

        abort_unless($allowed, 403, 'نوع التحقق غير متاح لهذا الحساب.');
    }
}
