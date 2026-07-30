<?php

declare(strict_types=1);

namespace Modules\Verification\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Modules\Verification\Models\IdentityVerification;

final class VerificationReviewedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly IdentityVerification $verification)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'تحديث حالة التحقق',
            'verification_id' => $this->verification->id,
            'verification_type' => $this->verification->type->value,
            'status' => $this->verification->status->value,
            'message' => 'تم تحديث حالة طلب التحقق الخاص بك.',
        ];
    }
}
