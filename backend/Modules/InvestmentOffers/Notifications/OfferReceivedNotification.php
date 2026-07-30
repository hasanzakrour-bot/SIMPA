<?php

declare(strict_types=1);
namespace Modules\InvestmentOffers\Notifications;
use Illuminate\Bus\Queueable; use Illuminate\Contracts\Queue\ShouldQueue; use Illuminate\Notifications\Notification; use Modules\InvestmentOffers\Models\InvestmentOffer;
final class OfferReceivedNotification extends Notification implements ShouldQueue { use Queueable; public function __construct(private readonly InvestmentOffer $offer){} public function via(object $notifiable): array{return ['database','mail'];} public function toArray(object $notifiable): array{return ['type'=>'offer.received','offer_id'=>$this->offer->id,'startup_project_id'=>$this->offer->startup_project_id];} public function toMail(object $notifiable): mixed{return (new \Illuminate\Notifications\Messages\MailMessage)->subject('SIMPA - Investment offer')->line('A new investment offer or counter offer is waiting for you.')->action('Review offer',url('/app/offers'));} }
