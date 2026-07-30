<?php

declare(strict_types=1);

namespace Modules\Startups\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Modules\Startups\Models\StartupProject;

final class StartupReviewedNotification extends Notification implements ShouldQueue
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
            'type' => 'startup_reviewed',
            'project_id' => $this->project->id,
            'project_name' => $this->project->name_ar,
            'status' => $this->project->status->value,
            'changes_requested' => $this->project->changes_requested,
            'message_ar' => 'تم تحديث نتيجة مراجعة مشروعك.',
            'message_en' => 'Your startup review result was updated.',
        ];
    }
}
