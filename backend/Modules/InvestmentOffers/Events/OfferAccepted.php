<?php

declare(strict_types=1);
namespace Modules\InvestmentOffers\Events;
use Illuminate\Foundation\Events\Dispatchable; use Illuminate\Queue\SerializesModels; use Modules\InvestmentOffers\Models\InvestmentOffer;
final class OfferAccepted { use Dispatchable, SerializesModels; public function __construct(public readonly InvestmentOffer $offer){} }
