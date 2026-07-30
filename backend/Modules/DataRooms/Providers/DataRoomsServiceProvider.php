<?php

declare(strict_types=1);
namespace Modules\DataRooms\Providers;
use Illuminate\Support\Facades\Gate; use Illuminate\Support\ServiceProvider; use Modules\DataRooms\Models\DataRoom; use Modules\DataRooms\Models\DataRoomFile; use Modules\DataRooms\Policies\DataRoomFilePolicy; use Modules\DataRooms\Policies\DataRoomPolicy;
final class DataRoomsServiceProvider extends ServiceProvider { public function boot(): void{Gate::policy(DataRoom::class,DataRoomPolicy::class);Gate::policy(DataRoomFile::class,DataRoomFilePolicy::class);} }
