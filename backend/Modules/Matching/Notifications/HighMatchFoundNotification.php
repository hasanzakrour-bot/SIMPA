<?php

declare(strict_types=1);

namespace Modules\Matching\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Modules\Matching\Models\ProjectMatch;

final class HighMatchFoundNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly ProjectMatch $match)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage())
            ->subject('SIMPA: مشروع جديد بدرجة توافق مرتفعة')
            ->line('تم العثور على مشروع متوافق مع تفضيلاتك الاستثمارية.')
            ->line('المشروع: '.$this->match->project->name_ar)
            ->line('نسبة التوافق: '.number_format((float) $this->match->score, 2).'%')
            ->action('عرض المطابقة', url('/app/matches/'.$this->match->id));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'high_project_match',
            'project_match_id' => $this->match->id,
            'startup_project_id' => $this->match->startup_project_id,
            'project_name_ar' => $this->match->project->name_ar,
            'project_name_en' => $this->match->project->name_en,
            'score' => (float) $this->match->score,
        ];
    }
}
