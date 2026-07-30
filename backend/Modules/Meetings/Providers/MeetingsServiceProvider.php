<?php

declare(strict_types=1);
namespace Modules\Meetings\Providers;
use Illuminate\Support\Facades\Gate; use Illuminate\Support\ServiceProvider; use Modules\Meetings\Models\Meeting; use Modules\Meetings\Policies\MeetingPolicy;
final class MeetingsServiceProvider extends ServiceProvider { public function boot(): void{Gate::policy(Meeting::class,MeetingPolicy::class);} }
