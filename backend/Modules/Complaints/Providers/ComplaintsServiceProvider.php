<?php

declare(strict_types=1);
namespace Modules\Complaints\Providers;
use Illuminate\Support\Facades\Gate; use Illuminate\Support\ServiceProvider; use Modules\Complaints\Models\Complaint; use Modules\Complaints\Policies\ComplaintPolicy;
final class ComplaintsServiceProvider extends ServiceProvider { public function boot(): void{Gate::policy(Complaint::class,ComplaintPolicy::class);} }
