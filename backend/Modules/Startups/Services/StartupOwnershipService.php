<?php

declare(strict_types=1);

namespace Modules\Startups\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Modules\AuditLogs\Services\AuditLogger;
use Modules\Startups\Models\StartupProject;

final class StartupOwnershipService
{
    public function __construct(private readonly AuditLogger $auditLogger) {}

    public function replace(User $actor, StartupProject $project, array $rows): StartupProject
    {
        return DB::transaction(function () use ($actor, $project, $rows): StartupProject {
            $before = $project->ownerships()->get()->toArray();
            $project->ownerships()->delete();
            foreach ($rows as $row) { $project->ownerships()->create($row); }
            $this->auditLogger->log($actor, 'startup.ownerships.replaced', $project, $before, $project->ownerships()->get()->toArray());
            return $project->fresh()->load([
                'teamMembers.project','metrics','financials','competitors','markets.country','markets.governorate','markets.city','partnerships','ownerships',
                'primaryCategory','categories','tags','country','governorate','city','milestones','fundingRequest.allocations','documents','statusHistories.actor:id,name,email',
            ]);
        });
    }
}
