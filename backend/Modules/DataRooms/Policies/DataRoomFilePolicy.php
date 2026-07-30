<?php

declare(strict_types=1);

namespace Modules\DataRooms\Policies;

use App\Models\User;
use Modules\DataRooms\Models\DataRoomFile;
use Modules\Deals\Models\Deal;

final class DataRoomFilePolicy
{
    private function ndaSatisfied(User $user, DataRoomFile $file): bool
    {
        if (! $file->nda_required) {
            return true;
        }

        return Deal::query()
            ->where('startup_project_id', $file->folder->room->startup_project_id)
            ->where('investor_user_id', $user->id)
            ->whereIn('status', [
                'nda_signed',
                'due_diligence',
                'term_sheet_negotiation',
                'term_sheet_signed',
                'contracts_pending',
                'payment_pending',
                'partially_funded',
                'funded',
                'completed',
            ])
            ->exists();
    }

    public function view(User $user, DataRoomFile $file): bool
    {
        $room = $file->folder->room;

        return $user->hasAnyRole(['super_admin', 'reviewer'])
            || $user->id === $room->owner_user_id
            || ($this->ndaSatisfied($user, $file)
                && $room->permissions()
                    ->where('user_id', $user->id)
                    ->where('can_view', true)
                    ->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()))
                    ->exists());
    }

    public function download(User $user, DataRoomFile $file): bool
    {
        $room = $file->folder->room;

        if (! $file->download_allowed) {
            return $user->id === $room->owner_user_id || $user->hasRole('super_admin');
        }

        return $user->id === $room->owner_user_id
            || $user->hasRole('super_admin')
            || ($this->ndaSatisfied($user, $file)
                && $room->permissions()
                    ->where('user_id', $user->id)
                    ->where('can_download', true)
                    ->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()))
                    ->exists());
    }

    public function delete(User $user, DataRoomFile $file): bool
    {
        return $user->id === $file->folder->room->owner_user_id || $user->hasRole('super_admin');
    }
}
