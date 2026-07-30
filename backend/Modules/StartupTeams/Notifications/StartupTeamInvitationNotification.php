<?php

declare(strict_types=1);

namespace Modules\StartupTeams\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

final class StartupTeamInvitationNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly string $projectName,
        public readonly string $inviterName,
        public readonly string $token,
    ) {}

    public function via(object $notifiable): array { return ['mail']; }

    public function toMail(object $notifiable): MailMessage
    {
        $frontend = rtrim((string) config('app.frontend_url', config('app.url')), '/');
        return (new MailMessage())
            ->subject('دعوة للانضمام إلى فريق مشروع على SIMPA')
            ->greeting('مرحبًا،')
            ->line("دعاك {$this->inviterName} للانضمام إلى فريق مشروع {$this->projectName}.")
            ->action('مراجعة الدعوة', "{$frontend}/team-invitations/{$this->token}")
            ->line('تنتهي صلاحية الدعوة بعد سبعة أيام.');
    }
}
