<?php

declare(strict_types=1);
namespace Modules\Meetings\Notifications;
use Illuminate\Bus\Queueable; use Illuminate\Contracts\Queue\ShouldQueue; use Illuminate\Notifications\Notification; use Modules\Meetings\Models\Meeting;
final class MeetingScheduledNotification extends Notification implements ShouldQueue { use Queueable; public function __construct(private readonly Meeting $meeting,private readonly bool $reminder=false){} public function via(object $notifiable): array{return ['database','mail'];} public function toArray(object $notifiable): array{return ['type'=>$this->reminder?'meeting.reminder':'meeting.scheduled','meeting_id'=>$this->meeting->id,'scheduled_at'=>$this->meeting->scheduled_at?->toISOString()];} public function toMail(object $notifiable): mixed{return (new \Illuminate\Notifications\Messages\MailMessage)->subject($this->reminder?'SIMPA - Meeting reminder':'SIMPA - Meeting scheduled')->line('A SIMPA investment meeting is scheduled for '.$this->meeting->scheduled_at?->toDateTimeString().'.')->action('Open meetings',url('/app/meetings'));} }
