<?php

declare(strict_types=1);

namespace Modules\AuditLogs\Services;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Modules\AuditLogs\Models\AuditLog;

final class AuditLogger
{
    public function log(
        ?User $actor,
        string $action,
        ?Model $auditable = null,
        ?array $oldValues = null,
        ?array $newValues = null,
    ): AuditLog {
        $request = app()->runningInConsole() ? null : request();

        return AuditLog::query()->create([
            'actor_user_id' => $actor?->id,
            'action' => $action,
            'auditable_type' => $auditable?->getMorphClass(),
            'auditable_id' => $auditable?->getKey(),
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
            'created_at' => now(),
        ]);
    }
}
