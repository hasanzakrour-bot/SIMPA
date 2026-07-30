<?php

declare(strict_types=1);
namespace Modules\Negotiations\Providers;
use Illuminate\Support\Facades\Gate; use Illuminate\Support\ServiceProvider; use Modules\Negotiations\Models\NegotiationThread; use Modules\Negotiations\Policies\NegotiationThreadPolicy;
final class NegotiationsServiceProvider extends ServiceProvider { public function boot(): void{Gate::policy(NegotiationThread::class,NegotiationThreadPolicy::class);} }
