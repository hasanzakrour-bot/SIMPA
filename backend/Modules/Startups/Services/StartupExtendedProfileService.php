<?php

declare(strict_types=1);

namespace Modules\Startups\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Modules\AuditLogs\Services\AuditLogger;
use Modules\Startups\Models\StartupCompetitor;
use Modules\Startups\Models\StartupFinancial;
use Modules\Startups\Models\StartupMarket;
use Modules\Startups\Models\StartupMetric;
use Modules\Startups\Models\StartupPartnership;
use Modules\Startups\Models\StartupProject;

final class StartupExtendedProfileService
{
    public function __construct(private readonly AuditLogger $auditLogger) {}

    public function replaceMetrics(User $actor, StartupProject $project, array $rows): StartupProject
    {
        return DB::transaction(function () use ($actor, $project, $rows): StartupProject {
            $before = $project->metrics()->get()->toArray();
            $project->metrics()->delete();
            foreach ($rows as $row) { $project->metrics()->create($row); }
            $this->syncMetricSummaries($project);
            $this->auditLogger->log($actor, 'startup.metrics.replaced', $project, $before, $project->metrics()->get()->toArray());
            return $this->load($project->fresh());
        });
    }

    public function replaceFinancials(User $actor, StartupProject $project, array $rows): StartupProject
    {
        return DB::transaction(function () use ($actor, $project, $rows): StartupProject {
            $before = $project->financials()->get()->toArray();
            $project->financials()->delete();
            foreach ($rows as $row) {
                $row['currency'] = strtoupper($row['currency']);
                $row['gross_profit'] = $row['gross_profit'] ?? ((float) $row['revenue'] - (float) ($row['cost_of_goods_sold'] ?? 0));
                $row['net_profit_loss'] = $row['net_profit_loss'] ?? ((float) $row['gross_profit'] - (float) ($row['operating_expenses'] ?? 0));
                $project->financials()->create($row);
            }
            $this->syncFinancialSummaries($project);
            $this->auditLogger->log($actor, 'startup.financials.replaced', $project, $before, $project->financials()->get()->toArray());
            return $this->load($project->fresh());
        });
    }

    public function replaceCompetitors(User $actor, StartupProject $project, array $rows): StartupProject
    {
        return $this->replace($actor, $project, 'competitors', $rows, StartupCompetitor::class, 'startup.competitors.replaced');
    }

    public function replaceMarkets(User $actor, StartupProject $project, array $rows): StartupProject
    {
        return $this->replace($actor, $project, 'markets', $rows, StartupMarket::class, 'startup.markets.replaced');
    }

    public function replacePartnerships(User $actor, StartupProject $project, array $rows): StartupProject
    {
        return $this->replace($actor, $project, 'partnerships', $rows, StartupPartnership::class, 'startup.partnerships.replaced');
    }

    private function replace(User $actor, StartupProject $project, string $relation, array $rows, string $model, string $action): StartupProject
    {
        return DB::transaction(function () use ($actor, $project, $relation, $rows, $model, $action): StartupProject {
            $before = $project->{$relation}()->get()->toArray();
            $project->{$relation}()->delete();
            foreach ($rows as $row) { $project->{$relation}()->create($row); }
            $this->auditLogger->log($actor, $action, $project, $before, $project->{$relation}()->get()->toArray());
            return $this->load($project->fresh());
        });
    }

    private function syncMetricSummaries(StartupProject $project): void
    {
        $latest = $project->metrics()->latest('recorded_at')->get()->unique(fn (StartupMetric $metric): string => $metric->metric_key->value);
        $map = [
            'registered_users'=>'registered_users','monthly_active_users'=>'monthly_active_users','paying_customers'=>'paying_customers',
            'growth_rate'=>'growth_rate','retention_rate'=>'retention_rate','churn_rate'=>'churn_rate',
            'downloads_count'=>'downloads_count','transactions_count'=>'transactions_count',
        ];
        $updates = [];
        foreach ($latest as $metric) {
            $key = $metric->metric_key->value;
            if (isset($map[$key])) { $updates[$map[$key]] = (float) $metric->value; }
        }
        if ($updates !== []) { $project->update($updates); }
    }

    private function syncFinancialSummaries(StartupProject $project): void
    {
        $latest = $project->financials()->latest('period_end')->first();
        if (! $latest) { return; }
        $updates = [
            'monthly_revenue'=>(float) $latest->revenue,
            'monthly_expenses'=>(float) $latest->operating_expenses,
            'burn_rate'=>$latest->burn_rate,
            'runway_months'=>$latest->runway_months,
        ];
        if ($latest->period_type->value === 'annual') { $updates['annual_revenue'] = (float) $latest->revenue; }
        $project->update($updates);
    }

    private function load(StartupProject $project): StartupProject
    {
        return $project->load([
            'teamMembers.project','metrics','financials','competitors','markets.country','markets.governorate','markets.city','partnerships','ownerships',
            'primaryCategory','categories','tags','country','governorate','city','milestones','fundingRequest.allocations','documents','statusHistories.actor:id,name,email',
        ]);
    }
}
