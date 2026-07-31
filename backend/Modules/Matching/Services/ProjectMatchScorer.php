<?php

declare(strict_types=1);

namespace Modules\Matching\Services;

use Modules\InvestmentPreferences\Enums\RiskLevel;
use Modules\InvestmentPreferences\Models\InvestorPreference;
use Modules\Matching\Enums\MatchCriterion;
use Modules\Matching\Enums\MatchDetailStatus;
use Modules\Matching\Models\MatchSetting;
use Modules\Startups\Enums\FundingRoundType;
use Modules\Startups\Enums\LegalRegistrationStatus;
use Modules\Startups\Enums\StartupStage;
use Modules\Startups\Models\StartupProject;

final class ProjectMatchScorer
{
    /** @var array<string, int> */
    private const STAGE_RANK = [
        'idea' => 1,
        'market_research' => 2,
        'proof_of_concept' => 3,
        'prototype' => 4,
        'mvp' => 5,
        'pilot' => 6,
        'beta_users' => 7,
        'active_users' => 8,
        'early_sales' => 9,
        'recurring_revenue' => 10,
        'growth' => 11,
        'expansion' => 12,
        'established' => 13,
    ];

    public function __construct(private readonly WeightedScoreCalculator $weightedScoreCalculator)
    {
    }

    /**
     * @param array<string, MatchSetting> $settings
     * @return array{
     *   score: float,
     *   eligible: bool,
     *   exclusion_reasons: array<int, array<string, mixed>>,
     *   strengths: array<int, array<string, mixed>>,
     *   weaknesses: array<int, array<string, mixed>>,
     *   suggestions: array<int, array<string, mixed>>,
     *   details: array<int, array<string, mixed>>
     * }
     */
    public function score(StartupProject $project, InvestorPreference $preference, array $settings): array
    {
        $details = [];
        $details[] = $this->withWeight($this->scoreCategory($project, $preference), $settings, MatchCriterion::CATEGORY);
        $details[] = $this->withWeight($this->scoreStage($project, $preference), $settings, MatchCriterion::STAGE);
        $details[] = $this->withWeight($this->scoreAmount($project, $preference), $settings, MatchCriterion::AMOUNT);
        $details[] = $this->withWeight($this->scoreDealTerms($project, $preference), $settings, MatchCriterion::DEAL_TERMS);
        $details[] = $this->withWeight($this->scoreLocation($project, $preference), $settings, MatchCriterion::LOCATION);
        $details[] = $this->withWeight($this->scoreTraction($project, $preference), $settings, MatchCriterion::TRACTION);
        $details[] = $this->withWeight($this->scoreTeam($project, $preference), $settings, MatchCriterion::TEAM);
        $details[] = $this->withWeight($this->scoreRiskAndConditions($project, $preference), $settings, MatchCriterion::RISK_CONDITIONS);
        $details[] = $this->withWeight($this->scoreStrategicValue($project, $preference), $settings, MatchCriterion::STRATEGIC_VALUE);

        $details = array_values(array_filter($details, static fn (?array $detail): bool => $detail !== null));
        $exclusions = [];
        $strengths = [];
        $weaknesses = [];
        $suggestions = [];

        foreach ($details as &$detail) {
            foreach ($detail['exclusions'] as $exclusion) {
                $exclusions[] = $exclusion;
            }
            if ((float) $detail['raw_score'] >= 80) {
                $strengths[] = [
                    'criterion' => $detail['criterion_key'],
                    'message_ar' => $detail['explanation_ar'],
                    'message_en' => $detail['explanation_en'],
                ];
            }
            if ((float) $detail['raw_score'] < 50) {
                $weaknesses[] = [
                    'criterion' => $detail['criterion_key'],
                    'message_ar' => $detail['explanation_ar'],
                    'message_en' => $detail['explanation_en'],
                ];
            }
            foreach ($detail['suggestions'] as $suggestion) {
                $suggestions[] = $suggestion;
            }
            unset($detail['exclusions'], $detail['suggestions']);
        }
        unset($detail);

        return [
            'score' => $this->weightedScoreCalculator->calculate($details),
            'eligible' => $exclusions === [],
            'exclusion_reasons' => $this->uniqueItems($exclusions),
            'strengths' => $this->uniqueItems($strengths),
            'weaknesses' => $this->uniqueItems($weaknesses),
            'suggestions' => $this->uniqueItems($suggestions),
            'details' => $details,
        ];
    }

    private function scoreCategory(StartupProject $project, InvestorPreference $preference): array
    {
        $projectCategoryIds = $project->categories->pluck('id')->map(fn ($id): int => (int) $id)->all();
        if ($project->primary_category_id !== null) {
            $projectCategoryIds[] = (int) $project->primary_category_id;
        }
        $projectCategoryIds = array_values(array_unique($projectCategoryIds));

        $excluded = $preference->excludedCategories->pluck('id')->map(fn ($id): int => (int) $id)->all();
        $preferredPriorities = $preference->preferredCategories
            ->mapWithKeys(static fn ($category): array => [
                (int) $category->id => max(1, (int) ($category->pivot?->priority ?? 1)),
            ])
            ->all();
        $preferred = array_map('intval', array_keys($preferredPriorities));
        $excludedHit = array_values(array_intersect($projectCategoryIds, $excluded));

        $exclusions = [];
        if ($excludedHit !== []) {
            $exclusions[] = $this->exclusion(
                'excluded_category',
                'المشروع ينتمي إلى مجال مستبعد من قبل المستثمر.',
                'The project belongs to an investor-excluded category.',
                ['category_ids' => $excludedHit]
            );
        }

        if ($preferred === []) {
            return $this->detail(60, 'لم يحدد المستثمر مجالات مفضلة، لذلك عومل المجال بصورة محايدة.', 'The investor has no preferred categories, so category fit is neutral.', [
                'project_category_ids' => $projectCategoryIds,
            ], $exclusions, [
                $this->suggestion('category', 'حدد مجالاتك الاستثمارية لرفع دقة المطابقة.', 'Define preferred investment categories to improve matching accuracy.'),
            ]);
        }

        if ($project->primary_category_id !== null && isset($preferredPriorities[(int) $project->primary_category_id])) {
            $priority = $preferredPriorities[(int) $project->primary_category_id];
            $score = max(85, 100 - (($priority - 1) * 5));

            return $this->detail($score, 'المجال الرئيسي للمشروع يطابق مجالًا مفضلًا للمستثمر حسب ترتيب الأولوية.', 'The startup primary sector matches an investor preference according to its priority.', [
                'primary_category_id' => (int) $project->primary_category_id,
                'investor_priority' => $priority,
            ], $exclusions);
        }

        $subcategoryHits = array_values(array_intersect($projectCategoryIds, $preferred));
        if ($subcategoryHits !== []) {
            $bestPriority = min(array_map(
                static fn (int $categoryId): int => $preferredPriorities[$categoryId] ?? 100,
                $subcategoryHits
            ));
            $score = max(70, 92 - (($bestPriority - 1) * 4));

            return $this->detail($score, 'يوجد تطابق بين المجالات الفرعية للمشروع واهتمامات المستثمر.', 'The startup secondary sectors match investor interests.', [
                'matched_category_ids' => $subcategoryHits,
                'best_investor_priority' => $bestPriority,
            ], $exclusions);
        }

        return $this->detail(20, 'لا يوجد تطابق واضح بين مجالات المشروع والمجالات المفضلة.', 'No clear category match was found.', [
            'project_category_ids' => $projectCategoryIds,
            'preferred_category_ids' => $preferred,
        ], $exclusions, [
            $this->suggestion('category', 'راجع تصنيف المشروع ومجالاته الفرعية.', 'Review the startup primary and secondary sector classification.'),
        ]);
    }

    private function scoreStage(StartupProject $project, InvestorPreference $preference): array
    {
        $preferredStages = $preference->preferredStages;
        $stage = $project->stage?->value;

        if ($preferredStages->isEmpty()) {
            return $this->detail(60, 'لم يحدد المستثمر مراحل مفضلة للمشاريع.', 'The investor has not defined preferred startup stages.', ['project_stage' => $stage]);
        }

        $match = $preferredStages->first(fn ($item): bool => $item->stage->value === $stage);
        if ($match !== null) {
            $priority = max(1, (int) $match->priority);
            $score = max(70, 100 - (($priority - 1) * 10));
            return $this->detail($score, 'مرحلة المشروع ضمن المراحل التي يفضلها المستثمر.', 'The startup stage is among the investor preferences.', [
                'project_stage' => $stage,
                'priority' => $priority,
            ]);
        }

        return $this->detail(20, 'مرحلة المشروع ليست ضمن المراحل المفضلة للمستثمر.', 'The startup stage is not preferred by the investor.', [
            'project_stage' => $stage,
            'preferred_stages' => $preferredStages->pluck('stage')->map(fn ($value) => $value->value)->values()->all(),
        ], [], [
            $this->suggestion('stage', 'أكمل معالم المشروع التي تنقله إلى مرحلة استثمارية مناسبة.', 'Complete milestones that move the startup to a more suitable investment stage.'),
        ]);
    }

    private function scoreAmount(StartupProject $project, InvestorPreference $preference): array
    {
        $funding = $project->fundingRequest;
        if ($funding === null) {
            return $this->detail(0, 'لا يوجد طلب استثمار مكتمل للمشروع.', 'The project has no completed funding request.', [], [], [
                $this->suggestion('amount', 'أكمل طلب الاستثمار وحدد الحد الأدنى المقبول.', 'Complete the funding request and define the minimum acceptable investment.'),
            ]);
        }

        $target = (float) ($funding->minimum_investment ?? $funding->amount_requested);
        $investorMin = $preference->min_investment_per_project !== null ? (float) $preference->min_investment_per_project : null;
        $limits = array_filter([
            $preference->max_investment_per_project !== null ? (float) $preference->max_investment_per_project : null,
            $preference->remaining_amount !== null ? (float) $preference->remaining_amount : null,
            $preference->available_amount !== null ? (float) $preference->available_amount : null,
        ], static fn ($value): bool => $value !== null && $value > 0);
        $investorMax = $limits === [] ? null : min($limits);
        $currencyMatches = strtoupper((string) $funding->currency) === strtoupper((string) $preference->currency);
        $exclusions = [];

        if ($investorMax !== null && $target > $investorMax && $preference->exclude_above_budget) {
            $exclusions[] = $this->exclusion(
                'above_budget',
                'الحد الأدنى المطلوب يتجاوز القدرة الاستثمارية المتاحة.',
                'The minimum requested investment exceeds the available budget.',
                ['required' => $target, 'available' => $investorMax, 'currency' => $funding->currency]
            );
        }

        if ($investorMax !== null && $target > $investorMax) {
            $score = max(0, min(40, ($investorMax / max($target, 1)) * 40));
        } elseif ($investorMin !== null && $target < $investorMin) {
            $score = max(30, min(75, ($target / max($investorMin, 1)) * 75));
        } else {
            $score = 100;
        }

        if (! $currencyMatches) {
            $score = min($score, 60);
        }

        return $this->detail(
            $score,
            $score >= 80 ? 'قيمة الاستثمار المطلوبة ضمن حدود المستثمر.' : 'قيمة الاستثمار أو العملة لا تتوافق بالكامل مع قدرة المستثمر.',
            $score >= 80 ? 'The required investment fits the investor limits.' : 'The investment amount or currency is not fully aligned with the investor capacity.',
            [
                'project_minimum_investment' => $target,
                'project_currency' => strtoupper((string) $funding->currency),
                'investor_minimum' => $investorMin,
                'investor_maximum' => $investorMax,
                'investor_currency' => strtoupper((string) $preference->currency),
            ],
            $exclusions,
            $score < 80 ? [$this->suggestion('amount', 'راجع الحد الأدنى للاستثمار أو فعّل المشاركة مع مستثمرين آخرين.', 'Review the minimum ticket or allow co-investment.')] : []
        );
    }

    private function scoreDealTerms(StartupProject $project, InvestorPreference $preference): array
    {
        $funding = $project->fundingRequest;
        if ($funding === null) {
            return $this->detail(0, 'شروط الجولة الاستثمارية غير متاحة.', 'Funding round terms are unavailable.');
        }

        $components = [];
        $exclusions = [];
        $suggestions = [];
        $instrument = $this->fundingInstrument($funding->round_type?->value);
        $preferredTypes = $preference->preferredFundingTypes
            ->pluck('funding_type')
            ->map(fn ($type): string => $type->value)
            ->all();

        $components[] = $preferredTypes === [] ? 60 : (in_array($instrument, $preferredTypes, true) ? 100 : 25);

        $equity = $funding->equity_offered_percentage !== null ? (float) $funding->equity_offered_percentage : null;
        if ($equity !== null) {
            $min = $preference->min_ownership_percentage !== null ? (float) $preference->min_ownership_percentage : null;
            $max = $preference->max_ownership_percentage !== null ? (float) $preference->max_ownership_percentage : null;
            $target = $preference->target_ownership_percentage !== null ? (float) $preference->target_ownership_percentage : null;
            $within = ($min === null || $equity >= $min) && ($max === null || $equity <= $max);
            $components[] = $within ? 100 : ($funding->equity_negotiable ? 65 : 20);

            if ($min !== null && $equity < $min && $preference->exclude_below_ownership) {
                $exclusions[] = $this->exclusion(
                    'ownership_below_minimum',
                    'نسبة الملكية المعروضة أقل من الحد الأدنى للمستثمر.',
                    'The offered ownership is below the investor minimum.',
                    ['offered' => $equity, 'minimum' => $min]
                );
            }
            if (! $funding->equity_negotiable && $preference->exclude_non_negotiable && ! $within) {
                $exclusions[] = $this->exclusion(
                    'non_negotiable_terms',
                    'الشروط غير قابلة للتفاوض ولا تقع ضمن النطاق المطلوب.',
                    'The non-negotiable terms are outside the investor range.',
                    ['offered' => $equity, 'target' => $target]
                );
            }
        }

        $valuation = $funding->pre_money_valuation !== null ? (float) $funding->pre_money_valuation : null;
        if ($valuation !== null && ($preference->min_valuation !== null || $preference->max_valuation !== null)) {
            $minValuation = $preference->min_valuation !== null ? (float) $preference->min_valuation : null;
            $maxValuation = $preference->max_valuation !== null ? (float) $preference->max_valuation : null;
            $withinValuation = ($minValuation === null || $valuation >= $minValuation)
                && ($maxValuation === null || $valuation <= $maxValuation);
            $components[] = $withinValuation ? 100 : 30;
        }

        $score = $this->average($components, 60);
        if ($score < 70) {
            $suggestions[] = $this->suggestion('deal_terms', 'راجع نوع التمويل والنسبة والتقييم أو وضح قابلية التفاوض.', 'Review the funding type, ownership, valuation, or negotiation flexibility.');
        }

        return $this->detail(
            $score,
            $score >= 80 ? 'شروط التمويل والنسبة والتقييم متوافقة.' : 'توجد فجوة في نوع التمويل أو النسبة أو التقييم.',
            $score >= 80 ? 'Funding type, ownership, and valuation are aligned.' : 'There is a gap in funding type, ownership, or valuation.',
            [
                'funding_instrument' => $instrument,
                'preferred_funding_types' => $preferredTypes,
                'equity_offered' => $equity,
                'equity_negotiable' => (bool) $funding->equity_negotiable,
                'pre_money_valuation' => $valuation,
            ],
            $exclusions,
            $suggestions
        );
    }

    private function scoreLocation(StartupProject $project, InvestorPreference $preference): array
    {
        $exclusions = [];
        foreach ($preference->excludedLocations as $location) {
            if ($this->locationMatches($project, $location->country_id, $location->governorate_id, $location->city_id)) {
                $exclusions[] = $this->exclusion(
                    'excluded_location',
                    'موقع المشروع ضمن المواقع المستبعدة.',
                    'The project location is explicitly excluded.',
                    ['country_id' => $project->country_id, 'governorate_id' => $project->governorate_id, 'city_id' => $project->city_id]
                );
                break;
            }
        }

        if ($preference->preferredLocations->isEmpty()) {
            $score = $preference->accepts_remote_projects && $project->remote_work_supported ? 80 : 60;
            return $this->detail($score, 'لم يحدد المستثمر موقعًا مفضلًا بشكل صريح.', 'The investor has not defined a specific preferred location.', [
                'remote_supported' => (bool) $project->remote_work_supported,
            ], $exclusions);
        }

        $best = 0;
        foreach ($preference->preferredLocations as $location) {
            if ((int) $location->country_id !== (int) $project->country_id) {
                continue;
            }
            $candidate = 70;
            if ($location->governorate_id !== null) {
                if ((int) $location->governorate_id !== (int) $project->governorate_id) {
                    continue;
                }
                $candidate = 85;
            }
            if ($location->city_id !== null) {
                if ((int) $location->city_id !== (int) $project->city_id) {
                    continue;
                }
                $candidate = 100;
            }
            $best = max($best, $candidate);
        }

        if ($best === 0 && $preference->accepts_international_projects) {
            $best = 50;
        }
        if ($best === 0 && $preference->accepts_remote_projects && $project->remote_work_supported) {
            $best = 55;
        }

        return $this->detail(
            $best,
            $best >= 70 ? 'موقع المشروع يتوافق مع التفضيلات الجغرافية.' : 'موقع المشروع لا يطابق المواقع المفضلة.',
            $best >= 70 ? 'The project location aligns with geographic preferences.' : 'The project location does not match preferred locations.',
            ['country_id' => $project->country_id, 'governorate_id' => $project->governorate_id, 'city_id' => $project->city_id],
            $exclusions,
            $best < 70 ? [$this->suggestion('location', 'وضح إمكانية العمل عن بعد أو التوسع إلى أسواق المستثمر.', 'Clarify remote operations or expansion into the investor preferred markets.')] : []
        );
    }

    private function scoreTraction(StartupProject $project, InvestorPreference $preference): array
    {
        $hasMvp = $this->stageRank($project->stage) >= self::STAGE_RANK[StartupStage::MVP->value];
        $hasSales = (int) $project->paying_customers > 0
            || (float) ($project->monthly_revenue ?? 0) > 0
            || (float) ($project->annual_revenue ?? 0) > 0;
        $components = [];
        $exclusions = [];

        if ($preference->requires_mvp) {
            $components[] = $hasMvp ? 100 : 0;
        }
        if ($preference->requires_sales) {
            $components[] = $hasSales ? 100 : 0;
        }
        if ($preference->min_completion_percentage !== null) {
            $required = max(1, (int) $preference->min_completion_percentage);
            $components[] = min(100, ((int) $project->completion_percentage / $required) * 100);
        }
        if ($preference->min_annual_revenue !== null) {
            $required = max(1, (float) $preference->min_annual_revenue);
            $components[] = min(100, ((float) ($project->annual_revenue ?? 0) / $required) * 100);
        }
        if ($preference->min_customers !== null) {
            $required = max(1, (int) $preference->min_customers);
            $components[] = min(100, ((int) $project->paying_customers / $required) * 100);
        }
        if ($preference->min_growth_rate !== null) {
            $required = max(0.01, (float) $preference->min_growth_rate);
            $components[] = min(100, max(0, ((float) ($project->growth_rate ?? 0) / $required) * 100));
        }

        if ($preference->exclude_without_mvp && ! $hasMvp) {
            $exclusions[] = $this->exclusion('without_mvp', 'المشروع لا يملك MVP وفق شرط الاستبعاد.', 'The project has no MVP as required by the exclusion rule.');
        }
        if ($preference->exclude_without_sales && ! $hasSales) {
            $exclusions[] = $this->exclusion('without_sales', 'المشروع لا يملك مبيعات وفق شرط الاستبعاد.', 'The project has no sales as required by the exclusion rule.');
        }

        if ($components === []) {
            $components = [
                min(100, max(20, $this->stageRank($project->stage) * 7.5)),
                $hasSales ? 100 : ($hasMvp ? 65 : 30),
                min(100, max(0, (int) $project->profile_completion_score)),
            ];
        }

        $score = $this->average($components, 50);
        return $this->detail(
            $score,
            $score >= 80 ? 'مؤشرات الإنجاز والمبيعات والنمو تلبي متطلبات المستثمر.' : 'بعض مؤشرات الإنجاز أو المبيعات أو النمو دون المطلوب.',
            $score >= 80 ? 'Traction, sales, and growth meet investor requirements.' : 'Some traction, sales, or growth indicators are below the target.',
            [
                'has_mvp' => $hasMvp,
                'has_sales' => $hasSales,
                'completion_percentage' => (int) $project->completion_percentage,
                'annual_revenue' => (float) ($project->annual_revenue ?? 0),
                'paying_customers' => (int) $project->paying_customers,
                'growth_rate' => (float) ($project->growth_rate ?? 0),
            ],
            $exclusions,
            $score < 80 ? [$this->suggestion('traction', 'حدّث مؤشرات المستخدمين والمبيعات والنمو وأرفق أدلة قابلة للمراجعة.', 'Update user, sales, and growth metrics with reviewable evidence.')] : []
        );
    }

    private function scoreTeam(StartupProject $project, InvestorPreference $preference): array
    {
        $activeMembers = $project->teamMembers
            ->filter(fn ($member): bool => $member->status?->value === 'active')
            ->count();
        $teamSize = 1 + $activeMembers;
        $min = $preference->preferred_team_size_min;
        $max = $preference->preferred_team_size_max;

        if ($min === null && $max === null) {
            $score = min(100, 60 + ($activeMembers * 8));
        } elseif (($min === null || $teamSize >= $min) && ($max === null || $teamSize <= $max)) {
            $score = 100;
        } elseif ($min !== null && $teamSize < $min) {
            $score = max(25, ($teamSize / max(1, $min)) * 80);
        } else {
            $score = max(45, 100 - (($teamSize - (int) $max) * 5));
        }

        return $this->detail(
            $score,
            $score >= 80 ? 'حجم الفريق يتوافق مع تفضيلات المستثمر.' : 'حجم الفريق لا يطابق النطاق المفضل بالكامل.',
            $score >= 80 ? 'The team size aligns with investor preferences.' : 'The team size is outside the preferred range.',
            ['team_size' => $teamSize, 'preferred_min' => $min, 'preferred_max' => $max],
            [],
            $score < 80 ? [$this->suggestion('team', 'أكمل بيانات الفريق والأدوار والخبرات الأساسية.', 'Complete team roles, experience, and key hiring needs.')] : []
        );
    }

    private function scoreRiskAndConditions(StartupProject $project, InvestorPreference $preference): array
    {
        $risk = $this->deriveRisk($project);
        $registered = $project->legal_registration_status === LegalRegistrationStatus::REGISTERED;
        $exclusions = [];
        $components = [];

        if (in_array($risk, $preference->excluded_risk_levels ?? [], true)) {
            $exclusions[] = $this->exclusion('excluded_risk', 'مستوى مخاطر المشروع مستبعد.', 'The project risk level is excluded.', ['risk_level' => $risk]);
        }
        if ($preference->exclude_unregistered_company && ! $registered) {
            $exclusions[] = $this->exclusion('unregistered_company', 'الشركة غير مسجلة قانونيًا وفق شرط الاستبعاد.', 'The company is not legally registered as required.');
        }

        if ($preference->risk_level === null) {
            $components[] = 60;
        } else {
            $accepted = match ($preference->risk_level) {
                RiskLevel::HIGH => ['low' => 100, 'medium' => 100, 'high' => 100],
                RiskLevel::MEDIUM => ['low' => 100, 'medium' => 100, 'high' => 35],
                RiskLevel::LOW => ['low' => 100, 'medium' => 55, 'high' => 15],
            };
            $components[] = $accepted[$risk];
        }

        if ($preference->requires_registered_company) {
            $components[] = $registered ? 100 : 0;
        }

        $score = $this->average($components, 60);
        return $this->detail(
            $score,
            $score >= 80 ? 'مستوى المخاطر والشروط الأساسية متوافق.' : 'مستوى المخاطر أو التسجيل القانوني لا يطابق الشروط بالكامل.',
            $score >= 80 ? 'Risk level and core conditions are aligned.' : 'Risk level or legal registration does not fully meet the conditions.',
            ['derived_risk_level' => $risk, 'registered_company' => $registered],
            $exclusions,
            $score < 80 ? [$this->suggestion('risk_conditions', 'وضح خطة تخفيض المخاطر واستكمل التسجيل القانوني عند الحاجة.', 'Clarify risk mitigation and complete legal registration when required.')] : []
        );
    }

    private function scoreStrategicValue(StartupProject $project, InvestorPreference $preference): array
    {
        $funding = $project->fundingRequest;
        $supportFlags = [
            (bool) $preference->offers_mentorship,
            (bool) $preference->offers_network_access,
            (bool) $preference->offers_technical_support,
            (bool) $preference->offers_marketing_support,
            (bool) $preference->offers_legal_support,
        ];
        $supportCount = count(array_filter($supportFlags));
        $components = [];

        if ($funding?->strategic_investor_required) {
            $components[] = $supportCount > 0 ? min(100, 50 + ($supportCount * 10)) : 15;
        } else {
            $components[] = 60 + ($supportCount * 8);
        }

        if ($preference->cares_about_impact) {
            $components[] = filled($project->impact_summary) ? 100 : 25;
        }

        $score = min(100, $this->average($components, 60));
        return $this->detail(
            $score,
            $score >= 80 ? 'يمكن للمستثمر تقديم قيمة استراتيجية مناسبة للمشروع.' : 'القيمة الاستراتيجية أو احتياجات الدعم غير واضحة بالكامل.',
            $score >= 80 ? 'The investor can provide relevant strategic value.' : 'Strategic value or support needs are not fully aligned.',
            [
                'strategic_investor_required' => (bool) ($funding?->strategic_investor_required ?? false),
                'support_capabilities_count' => $supportCount,
                'impact_available' => filled($project->impact_summary),
            ],
            [],
            $score < 80 ? [$this->suggestion('strategic_value', 'حدد بدقة نوع الإرشاد أو العلاقات أو الدعم المطلوب.', 'Specify the mentorship, network, or operational support required.')] : []
        );
    }

    private function withWeight(array $detail, array $settings, MatchCriterion $criterion): ?array
    {
        $setting = $settings[$criterion->value] ?? null;
        if ($setting === null || ! $setting->is_enabled) {
            return null;
        }

        $detail['criterion_key'] = $criterion->value;
        $detail['weight'] = (float) $setting->weight;
        $detail['weighted_score'] = round(((float) $detail['raw_score'] / 100) * (float) $setting->weight, 4);
        $detail['status'] = $detail['exclusions'] !== []
            ? MatchDetailStatus::EXCLUDED->value
            : $this->statusForScore((float) $detail['raw_score'])->value;

        return $detail;
    }

    private function detail(
        float|int $score,
        string $explanationAr,
        string $explanationEn,
        array $evidence = [],
        array $exclusions = [],
        array $suggestions = []
    ): array {
        return [
            'raw_score' => round(max(0, min(100, (float) $score)), 2),
            'explanation_ar' => $explanationAr,
            'explanation_en' => $explanationEn,
            'evidence' => $evidence,
            'exclusions' => $exclusions,
            'suggestions' => $suggestions,
        ];
    }

    private function statusForScore(float $score): MatchDetailStatus
    {
        return match (true) {
            $score >= 80 => MatchDetailStatus::MATCHED,
            $score >= 50 => MatchDetailStatus::PARTIAL,
            default => MatchDetailStatus::UNMATCHED,
        };
    }

    private function stageRank(StartupStage|string|null $stage): int
    {
        $value = $stage instanceof StartupStage ? $stage->value : (string) $stage;
        return self::STAGE_RANK[$value] ?? 0;
    }

    private function deriveRisk(StartupProject $project): string
    {
        $rank = $this->stageRank($project->stage);
        $hasSales = (int) $project->paying_customers > 0 || (float) ($project->annual_revenue ?? 0) > 0;

        if ($rank <= self::STAGE_RANK[StartupStage::PROTOTYPE->value]) {
            return 'high';
        }
        if ($rank <= self::STAGE_RANK[StartupStage::ACTIVE_USERS->value] && ! $hasSales) {
            return 'medium';
        }

        return 'low';
    }

    private function fundingInstrument(?string $roundType): string
    {
        return match ($roundType) {
            FundingRoundType::CONVERTIBLE_NOTE->value => 'convertible_note',
            FundingRoundType::DEBT->value => 'debt',
            FundingRoundType::PROJECT_FINANCE->value => 'project_finance',
            FundingRoundType::STRATEGIC_PARTNERSHIP->value => 'strategic_partnership',
            default => 'equity',
        };
    }

    private function locationMatches(StartupProject $project, int $countryId, ?int $governorateId, ?int $cityId): bool
    {
        if ((int) $project->country_id !== $countryId) {
            return false;
        }
        if ($governorateId !== null && (int) $project->governorate_id !== $governorateId) {
            return false;
        }
        if ($cityId !== null && (int) $project->city_id !== $cityId) {
            return false;
        }

        return true;
    }

    private function average(array $values, float $fallback): float
    {
        if ($values === []) {
            return $fallback;
        }

        return array_sum($values) / count($values);
    }

    private function exclusion(string $code, string $messageAr, string $messageEn, array $evidence = []): array
    {
        return [
            'code' => $code,
            'message_ar' => $messageAr,
            'message_en' => $messageEn,
            'evidence' => $evidence,
        ];
    }

    private function suggestion(string $criterion, string $messageAr, string $messageEn): array
    {
        return [
            'criterion' => $criterion,
            'message_ar' => $messageAr,
            'message_en' => $messageEn,
        ];
    }

    private function uniqueItems(array $items): array
    {
        $seen = [];
        $result = [];
        foreach ($items as $item) {
            $key = md5(json_encode($item, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '');
            if (isset($seen[$key])) {
                continue;
            }
            $seen[$key] = true;
            $result[] = $item;
        }

        return $result;
    }
}
