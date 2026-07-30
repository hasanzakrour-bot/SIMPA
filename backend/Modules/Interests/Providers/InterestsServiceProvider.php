<?php

declare(strict_types=1);
namespace Modules\Interests\Providers;
use Illuminate\Support\Facades\Gate; use Illuminate\Support\ServiceProvider; use Modules\Interests\Models\InvestmentInterest; use Modules\Interests\Policies\InvestmentInterestPolicy;
final class InterestsServiceProvider extends ServiceProvider { public function boot(): void{Gate::policy(InvestmentInterest::class,InvestmentInterestPolicy::class);} }
