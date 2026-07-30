<?php

declare(strict_types=1);
namespace Modules\InvestmentOffers\Providers;
use Illuminate\Support\Facades\Gate; use Illuminate\Support\ServiceProvider; use Modules\InvestmentOffers\Models\InvestmentOffer; use Modules\InvestmentOffers\Policies\InvestmentOfferPolicy;
final class InvestmentOffersServiceProvider extends ServiceProvider { public function boot(): void{Gate::policy(InvestmentOffer::class,InvestmentOfferPolicy::class);} }
