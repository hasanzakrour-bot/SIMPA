<?php

declare(strict_types=1);
namespace Modules\Interests\Notifications;
use Illuminate\Bus\Queueable; use Illuminate\Contracts\Queue\ShouldQueue; use Illuminate\Notifications\Notification; use Modules\Interests\Models\InvestmentInterest;
final class InterestReceivedNotification extends Notification implements ShouldQueue { use Queueable; public function __construct(private readonly InvestmentInterest $interest){} public function via(object $notifiable): array{return ['database','mail'];} public function toArray(object $notifiable): array{return ['type'=>'interest.received','interest_id'=>$this->interest->id,'startup_project_id'=>$this->interest->startup_project_id];} public function toMail(object $notifiable): mixed{return (new \Illuminate\Notifications\Messages\MailMessage)->subject('SIMPA - New investment interest')->line('A new investor has expressed interest in your startup.')->action('Open SIMPA',url('/app/interests'));} }
