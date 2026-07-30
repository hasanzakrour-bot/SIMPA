<?php

declare(strict_types=1);
namespace Modules\Deals\Providers;
use Illuminate\Support\Facades\Event; use Illuminate\Support\Facades\Gate; use Illuminate\Support\ServiceProvider; use Modules\Deals\Listeners\CreateDealFromAcceptedOffer; use Modules\Deals\Models\Deal; use Modules\Deals\Policies\DealPolicy; use Modules\InvestmentOffers\Events\OfferAccepted;
final class DealsServiceProvider extends ServiceProvider { public function boot(): void{Gate::policy(Deal::class,DealPolicy::class);Event::listen(OfferAccepted::class,CreateDealFromAcceptedOffer::class);} }
