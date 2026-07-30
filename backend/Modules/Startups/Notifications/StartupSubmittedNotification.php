<?php

declare(strict_types=1);

namespace Modules\Startups\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Modules\Startups\Models\StartupProject;

final class StartupSubmittedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly StartupProject $project)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'startup_submitted',
            'project_id' => $this->project->id,
            'project_name' => $this->project->name_ar,
            'message_ar' => 'تم إرسال مشروع جديد للمراجعة.',
            'message_en' => 'A new startup project was submitted for review.',
        ];
    }
}
