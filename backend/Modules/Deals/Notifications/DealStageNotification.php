<?php

declare(strict_types=1);
namespace Modules\Deals\Notifications;
use Illuminate\Bus\Queueable; use Illuminate\Contracts\Queue\ShouldQueue; use Illuminate\Notifications\Notification; use Modules\Deals\Models\Deal;
final class DealStageNotification extends Notification implements ShouldQueue { use Queueable; public function __construct(private readonly Deal $deal,private readonly string $from,private readonly string $to){} public function via(object $notifiable): array{return ['database','mail'];} public function toArray(object $notifiable): array{return ['type'=>'deal.stage.changed','deal_id'=>$this->deal->id,'from_status'=>$this->from,'to_status'=>$this->to];} public function toMail(object $notifiable): mixed{return (new \Illuminate\Notifications\Messages\MailMessage)->subject('SIMPA - Deal stage changed')->line("The deal moved from {$this->from} to {$this->to}.")->action('Open deal',url('/app/deals/'.$this->deal->id));} }
