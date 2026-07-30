<?php

declare(strict_types=1);

namespace Modules\Startups\Services;

use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Modules\AuditLogs\Services\AuditLogger;
use Modules\StartupTeams\Enums\TeamMemberPermission;
use Modules\StartupTeams\Enums\TeamMemberStatus;
use Modules\StartupTeams\Models\StartupTeamMember;
use Modules\Startups\Enums\StartupStatus;
use Modules\Startups\Events\StartupProjectPublished;
use Modules\Startups\Events\StartupProjectReviewed;
use Modules\Startups\Events\StartupProjectSubmitted;
use Modules\Startups\Models\StartupProject;
use Modules\Startups\Models\StartupStatusHistory;
use Modules\Startups\Models\StartupTag;

final class StartupProjectService
{
    public function __construct(
        private readonly StartupCompletionCalculator $completionCalculator,
        private readonly FundingAllocationService $allocationService,
        private readonly AuditLogger $auditLogger,
    ) {
    }

    public function createDraft(User $owner, array $data): StartupProject
    {
        return DB::transaction(function () use ($owner, $data): StartupProject {
            $project = StartupProject::query()->create([
                'owner_user_id' => $owner->id,
                'name_ar' => $data['name_ar'],
                'name_en' => $data['name_en'] ?? null,
                'project_type' => $data['project_type'],
                'primary_category_id' => $data['primary_category_id'] ?? null,
                'short_description' => $data['short_description'] ?? null,
                'status' => StartupStatus::DRAFT,
            ]);

            $this->syncTaxonomy($project, $data);
            $this->refreshCompletion($project);
            $this->recordStatus($project, $owner, null, StartupStatus::DRAFT, 'startup.created');
            $this->auditLogger->log($owner, 'startup.created', $project, null, $project->fresh()->toArray());

            return $this->loadProject($project->fresh());
        });
    }

    public function updateBasic(User $actor, StartupProject $project, array $data): StartupProject
    {
        return $this->updateSection($actor, $project, $data, 'startup.basic.updated', true);
    }

    public function updateProblemSolution(User $actor, StartupProject $project, array $data): StartupProject
    {
        return $this->updateSection($actor, $project, $data, 'startup.problem-solution.updated');
    }

    public function updateMarket(User $actor, StartupProject $project, array $data): StartupProject
    {
        return $this->updateSection($actor, $project, $data, 'startup.market.updated');
    }

    public function updateTraction(User $actor, StartupProject $project, array $data): StartupProject
    {
        return $this->updateSection($actor, $project, $data, 'startup.traction.updated');
    }

    public function updateBusinessModel(User $actor, StartupProject $project, array $data): StartupProject
    {
        return $this->updateSection($actor, $project, $data, 'startup.business-model.updated');
    }

    public function updateFunding(User $actor, StartupProject $project, array $data): StartupProject
    {
        $this->assertProjectEditableByActor($actor, $project);

        return DB::transaction(function () use ($actor, $project, $data): StartupProject {
            $before = $project->fundingRequest?->toArray();
            $fundingRequest = $project->fundingRequest()->updateOrCreate(
                ['startup_project_id' => $project->id],
                $data
            );

            if ($fundingRequest->allocations()->exists()) {
                $this->allocationService->replace(
                    $fundingRequest,
                    $fundingRequest->allocations->map(fn ($allocation): array => [
                        'category' => $allocation->category->value,
                        'custom_label' => $allocation->custom_label,
                        'percentage' => (float) $allocation->percentage,
                    ])->all()
                );
            }

            $this->refreshCompletion($project);
            $this->auditLogger->log(
                $actor,
                'startup.funding.updated',
                $project,
                $before,
                $fundingRequest->fresh('allocations')->toArray()
            );

            return $this->loadProject($project->fresh());
        });
    }

    /** @param array<int, array<string, mixed>> $allocations */
    public function replaceAllocations(User $actor, StartupProject $project, array $allocations): StartupProject
    {
        $this->assertProjectEditableByActor($actor, $project);

        if ($project->fundingRequest === null) {
            throw ValidationException::withMessages([
                'funding_request' => ['يجب حفظ طلب الاستثمار قبل توزيع استخدام المبلغ.'],
            ]);
        }

        $this->allocationService->replace($project->fundingRequest, $allocations);
        $this->refreshCompletion($project);
        $this->auditLogger->log($actor, 'startup.funding-allocations.updated', $project);

        return $this->loadProject($project->fresh());
    }

    /** @param array<int, array<string, mixed>> $milestones */
    public function replaceMilestones(User $actor, StartupProject $project, array $milestones): StartupProject
    {
        $this->assertProjectEditableByActor($actor, $project);

        DB::transaction(function () use ($project, $milestones): void {
            $project->milestones()->delete();

            foreach ($milestones as $index => $milestone) {
                $project->milestones()->create([
                    ...$milestone,
                    'sort_order' => $milestone['sort_order'] ?? $index,
                    'completed_at' => ($milestone['is_completed'] ?? false)
                        ? ($milestone['completed_at'] ?? now()->toDateString())
                        : null,
                ]);
            }
        });

        $this->auditLogger->log($actor, 'startup.milestones.updated', $project);

        return $this->loadProject($project->fresh());
    }

    public function submit(User $owner, StartupProject $project): StartupProject
    {
        $this->assertOwnerEditable($owner, $project);
        $project = $this->loadProject($project);
        $score = $this->completionCalculator->calculate($project);

        if ($score < 100) {
            throw ValidationException::withMessages([
                'project' => ["لا يمكن إرسال المشروع قبل اكتمال جميع الأقسام المطلوبة. نسبة الاكتمال الحالية {$score}%."],
            ]);
        }

        return DB::transaction(function () use ($owner, $project, $score): StartupProject {
            $from = $project->status;
            $before = $project->toArray();
            $project->forceFill([
                'status' => StartupStatus::PENDING_REVIEW,
                'profile_completion_score' => $score,
                'submitted_at' => now(),
                'reviewed_by' => null,
                'reviewed_at' => null,
                'review_notes' => null,
                'changes_requested' => null,
            ])->save();

            $this->recordStatus($project, $owner, $from, StartupStatus::PENDING_REVIEW, 'startup.submitted');
            $this->auditLogger->log($owner, 'startup.submitted', $project, $before, $project->fresh()->toArray());
            $project = $this->loadProject($project->fresh());
            StartupProjectSubmitted::dispatch($project);

            return $project;
        });
    }

    public function review(User $reviewer, StartupProject $project, array $data): StartupProject
    {
        if ($project->status !== StartupStatus::PENDING_REVIEW) {
            throw ValidationException::withMessages([
                'project' => ['لا يمكن مراجعة المشروع في حالته الحالية.'],
            ]);
        }

        $target = StartupStatus::from($data['status']);
        $allowed = [StartupStatus::CHANGES_REQUESTED, StartupStatus::APPROVED, StartupStatus::REJECTED];

        if (! in_array($target, $allowed, true)) {
            throw ValidationException::withMessages(['status' => ['حالة المراجعة غير مسموحة.']]);
        }

        return DB::transaction(function () use ($reviewer, $project, $data, $target): StartupProject {
            $from = $project->status;
            $before = $project->toArray();
            $project->forceFill([
                'status' => $target,
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now(),
                'review_notes' => $data['review_notes'] ?? null,
                'changes_requested' => $target === StartupStatus::CHANGES_REQUESTED
                    ? $data['changes_requested']
                    : null,
                'slug' => $target === StartupStatus::APPROVED
                    ? ($project->slug ?: $this->uniqueSlug($project))
                    : $project->slug,
            ])->save();

            $this->recordStatus($project, $reviewer, $from, $target, $data['review_notes'] ?? null);
            $this->auditLogger->log($reviewer, 'startup.reviewed', $project, $before, $project->fresh()->toArray());
            $project = $this->loadProject($project->fresh());
            StartupProjectReviewed::dispatch($project);

            return $project;
        });
    }

    public function publish(User $publisher, StartupProject $project): StartupProject
    {
        if ($project->status !== StartupStatus::APPROVED) {
            throw ValidationException::withMessages([
                'project' => ['لا يمكن نشر المشروع قبل اعتماده.'],
            ]);
        }

        return DB::transaction(function () use ($publisher, $project): StartupProject {
            $from = $project->status;
            $before = $project->toArray();
            $project->forceFill([
                'status' => StartupStatus::PUBLISHED,
                'slug' => $project->slug ?: $this->uniqueSlug($project),
                'published_at' => now(),
            ])->save();

            $this->recordStatus($project, $publisher, $from, StartupStatus::PUBLISHED, 'startup.published');
            $this->auditLogger->log($publisher, 'startup.published', $project, $before, $project->fresh()->toArray());
            $project = $this->loadProject($project->fresh());
            StartupProjectPublished::dispatch($project);

            return $project;
        });
    }

    public function deleteDraft(User $owner, StartupProject $project): void
    {
        $this->assertOwnerEditable($owner, $project);
        $this->auditLogger->log($owner, 'startup.deleted', $project, $project->toArray());
        $project->delete();
    }

    private function updateSection(
        User $actor,
        StartupProject $project,
        array $data,
        string $auditAction,
        bool $syncTaxonomy = false,
    ): StartupProject {
        $this->assertProjectEditableByActor($actor, $project);

        return DB::transaction(function () use ($actor, $project, $data, $auditAction, $syncTaxonomy): StartupProject {
            $before = $project->toArray();
            $project->fill(Arr::except($data, ['category_ids', 'tags']))->save();

            if ($syncTaxonomy) {
                $this->syncTaxonomy($project, $data);
            }

            $this->refreshCompletion($project);
            $this->auditLogger->log($actor, $auditAction, $project, $before, $project->fresh()->toArray());

            return $this->loadProject($project->fresh());
        });
    }

    private function syncTaxonomy(StartupProject $project, array $data): void
    {
        if (array_key_exists('category_ids', $data) || array_key_exists('primary_category_id', $data)) {
            $categoryIds = collect($data['category_ids'] ?? [])
                ->push($data['primary_category_id'] ?? $project->primary_category_id)
                ->filter()
                ->unique()
                ->values()
                ->all();
            $project->categories()->sync($categoryIds);
        }

        if (array_key_exists('tags', $data)) {
            $tagIds = collect($data['tags'])
                ->filter(fn ($tag): bool => is_string($tag) && filled(trim($tag)))
                ->map(function (string $tag): int {
                    $name = trim($tag);
                    return StartupTag::query()->firstOrCreate(
                        ['slug' => Str::slug($name) ?: Str::lower(Str::random(12))],
                        ['name' => $name]
                    )->id;
                })
                ->unique()
                ->all();
            $project->tags()->sync($tagIds);
        }
    }

    private function refreshCompletion(StartupProject $project): void
    {
        $project = $this->loadProject($project->fresh());
        $project->forceFill([
            'profile_completion_score' => $this->completionCalculator->calculate($project),
        ])->save();
    }

    private function assertProjectEditableByActor(User $actor, StartupProject $project): void
    {
        if (! $project->status->isEditableByOwner()) {
            throw ValidationException::withMessages([
                'project' => ['لا يمكن تعديل المشروع في حالته الحالية.'],
            ]);
        }

        if ($project->owner_user_id === $actor->id) {
            return;
        }

        $memberCanUpdate = StartupTeamMember::query()
            ->where('startup_project_id', $project->id)
            ->where('user_id', $actor->id)
            ->where('status', TeamMemberStatus::ACTIVE->value)
            ->whereNull('deleted_at')
            ->get(['permissions'])
            ->contains(
                fn (StartupTeamMember $member): bool => $member->hasPermission(TeamMemberPermission::PROJECT_UPDATE)
            );

        abort_unless($memberCanUpdate, 403);
    }

    private function assertOwnerEditable(User $actor, StartupProject $project): void
    {
        abort_unless($project->owner_user_id === $actor->id, 403);

        if (! $project->status->isEditableByOwner()) {
            throw ValidationException::withMessages([
                'project' => ['لا يمكن تعديل المشروع في حالته الحالية.'],
            ]);
        }
    }

    private function recordStatus(
        StartupProject $project,
        ?User $actor,
        ?StartupStatus $from,
        StartupStatus $to,
        ?string $reason,
    ): void {
        StartupStatusHistory::query()->create([
            'startup_project_id' => $project->id,
            'actor_user_id' => $actor?->id,
            'from_status' => $from,
            'to_status' => $to,
            'reason' => $reason,
            'metadata' => ['workflow_version' => $project->workflow_version],
            'created_at' => now(),
        ]);
    }

    private function uniqueSlug(StartupProject $project): string
    {
        $base = Str::slug($project->name_en ?: $project->name_ar) ?: 'startup-'.$project->id;
        $slug = $base;
        $counter = 1;

        while (StartupProject::withTrashed()
            ->where('slug', $slug)
            ->where('id', '!=', $project->id)
            ->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    private function loadProject(StartupProject $project): StartupProject
    {
        return $project->load([
            'owner:id,name,email', 'reviewer:id,name,email', 'primaryCategory', 'categories',
            'tags', 'country', 'governorate', 'city', 'milestones',
            'fundingRequest.allocations', 'documents', 'statusHistories.actor:id,name,email',
        ]);
    }
}
