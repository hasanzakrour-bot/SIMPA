<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Modules\Categories\Models\StartupCategory;
use Modules\Complaints\Models\Complaint;
use Modules\Conversations\Models\Conversation;
use Modules\Conversations\Models\ConversationParticipant;
use Modules\Conversations\Models\Message;
use Modules\DataRooms\Models\DataRoom;
use Modules\DataRooms\Models\DataRoomFolder;
use Modules\DataRooms\Models\DataRoomPermission;
use Modules\Deals\Models\Deal;
use Modules\Deals\Models\DealParticipant;
use Modules\Deals\Models\DealStageHistory;
use Modules\Interests\Models\InvestmentInterest;
use Modules\InvestmentOffers\Models\InvestmentOffer;
use Modules\InvestmentOffers\Models\InvestmentOfferVersion;
use Modules\InvestmentPreferences\Models\InvestorPreference;
use Modules\Locations\Models\City;
use Modules\Locations\Models\Country;
use Modules\Locations\Models\Governorate;
use Modules\Matching\Models\MatchScoreDetail;
use Modules\Matching\Models\ProjectMatch;
use Modules\Meetings\Models\Meeting;
use Modules\Meetings\Models\MeetingParticipant;
use Modules\Negotiations\Models\NegotiationMessage;
use Modules\Negotiations\Models\NegotiationThread;
use Modules\Profiles\Models\InvestorProfile;
use Modules\Profiles\Models\StartupOwnerProfile;
use Modules\Profiles\Models\UserProfile;
use Modules\Startups\Enums\FundingAllocationCategory;
use Modules\Startups\Models\StartupProject;
use Spatie\Permission\Models\Role;

final class SimpaDemoSeeder extends Seeder
{
    use WithoutModelEvents;

    private const PASSWORD = 'Password123!';

    public function run(): void
    {
        if (app()->environment('production') && ! filter_var(env('SIMPA_ALLOW_DEMO_SEED', false), FILTER_VALIDATE_BOOL)) {
            throw new \RuntimeException('Demo seeding is blocked in production. Set SIMPA_ALLOW_DEMO_SEED=true only when you intentionally want demo data.');
        }

        DB::transaction(function (): void {
            $location = $this->seedLocation();
            $categories = $this->seedCategories();
            $users = $this->seedUsersAndProfiles($location);
            $projects = $this->seedProjects($users, $location, $categories);
            $preference = $this->seedInvestorPreference($users['investor'], $location, $categories);
            $matches = $this->seedMatches($users['investor'], $preference, $projects);
            $workflow = $this->seedInvestmentWorkflow($users, $projects['fintech'], $matches['fintech']);
            $this->seedCollaboration($users, $projects['fintech'], $workflow);
            $this->seedComplaint($users, $projects['fintech']);
        });

        $this->command?->newLine();
        $this->command?->info('SIMPA demo data is ready.');
        $this->command?->table(
            ['Role', 'Email', 'Password'],
            [
                ['Super Admin', 'admin@simpa.test', self::PASSWORD],
                ['Reviewer', 'reviewer@simpa.test', self::PASSWORD],
                ['Startup Owner', 'owner@simpa.test', self::PASSWORD],
                ['Investor', 'investor@simpa.test', self::PASSWORD],
            ]
        );
    }

    /** @return array{country:Country,governorate:Governorate,city:City} */
    private function seedLocation(): array
    {
        $country = Country::query()->updateOrCreate(
            ['iso2' => 'SY'],
            [
                'iso3' => 'SYR',
                'name_ar' => 'سوريا',
                'name_en' => 'Syria',
                'phone_code' => '+963',
                'is_active' => true,
            ]
        );

        $governorate = Governorate::query()->updateOrCreate(
            ['country_id' => $country->id, 'name_en' => 'Damascus'],
            ['code' => 'DAM', 'name_ar' => 'دمشق', 'is_active' => true]
        );

        $city = City::query()->updateOrCreate(
            ['governorate_id' => $governorate->id, 'name_en' => 'Damascus'],
            [
                'country_id' => $country->id,
                'name_ar' => 'دمشق',
                'postal_code' => null,
                'is_active' => true,
            ]
        );

        return compact('country', 'governorate', 'city');
    }

    /** @return array<string,StartupCategory> */
    private function seedCategories(): array
    {
        $items = [
            'fintech' => ['التكنولوجيا المالية', 'FinTech', 10],
            'healthtech' => ['التكنولوجيا الصحية', 'HealthTech', 20],
            'agritech' => ['التكنولوجيا الزراعية', 'AgriTech', 30],
        ];

        $categories = [];
        foreach ($items as $slug => [$nameAr, $nameEn, $sortOrder]) {
            $categories[$slug] = StartupCategory::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'name_ar' => $nameAr,
                    'name_en' => $nameEn,
                    'sort_order' => $sortOrder,
                    'is_active' => true,
                ]
            );
        }

        return $categories;
    }

    /** @param array{country:Country,governorate:Governorate,city:City} $location
     *  @return array{admin:User,reviewer:User,owner:User,investor:User}
     */
    private function seedUsersAndProfiles(array $location): array
    {
        foreach (UserRole::cases() as $role) {
            Role::findOrCreate($role->value, 'web');
        }

        $admin = $this->upsertUser('SIMPA Administrator', 'admin@simpa.test', UserRole::SUPER_ADMIN);
        $reviewer = $this->upsertUser('SIMPA Reviewer', 'reviewer@simpa.test', UserRole::REVIEWER);
        $owner = $this->upsertUser('Demo Startup Owner', 'owner@simpa.test', UserRole::STARTUP_OWNER);
        $investor = $this->upsertUser('Demo Investor', 'investor@simpa.test', UserRole::INVESTOR);

        foreach ([$admin, $reviewer, $owner, $investor] as $user) {
            UserProfile::query()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nationality_country_id' => $location['country']->id,
                    'residence_country_id' => $location['country']->id,
                    'governorate_id' => $location['governorate']->id,
                    'city_id' => $location['city']->id,
                    'phone_country_code' => '+963',
                    'phone_number' => '900000'.str_pad((string) $user->id, 3, '0', STR_PAD_LEFT),
                    'general_address' => 'Damascus, Syria',
                    'job_title' => $user->hasRole(UserRole::INVESTOR->value) ? 'Angel Investor' : 'Entrepreneur',
                    'bio' => 'SIMPA demonstration account used for acceptance testing and product presentations.',
                    'years_experience' => 8,
                    'preferred_language' => 'ar',
                    'communication_preferences' => ['email' => true, 'in_app' => true],
                    'completion_percentage' => 100,
                    'phone_verified_at' => now(),
                ]
            );
        }

        StartupOwnerProfile::query()->updateOrCreate(
            ['user_id' => $owner->id],
            [
                'working_commitment' => 'full_time',
                'commitment_percentage' => 100,
                'can_relocate' => true,
                'skills' => ['Product Strategy', 'Software Engineering', 'Sales'],
                'previous_projects' => ['B2B SaaS marketplace'],
                'previous_companies' => ['Demo Digital Solutions'],
                'completion_percentage' => 100,
            ]
        );

        InvestorProfile::query()->updateOrCreate(
            ['user_id' => $investor->id],
            [
                'investor_type' => 'angel_investor',
                'investor_bio' => 'Early-stage investor focused on scalable technology businesses in the region.',
                'investment_years_experience' => 10,
                'expertise_areas' => ['FinTech', 'HealthTech', 'Go-to-Market'],
                'languages' => ['ar', 'en'],
                'total_investment_capacity' => 1000000,
                'capacity_currency' => 'USD',
                'represents_organization' => false,
                'completion_percentage' => 100,
            ]
        );

        return compact('admin', 'reviewer', 'owner', 'investor');
    }

    private function upsertUser(string $name, string $email, UserRole $role): User
    {
        $user = User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make(self::PASSWORD),
                'status' => AccountStatus::ACTIVE,
            ]
        );

        $user->forceFill(['email_verified_at' => now()])->save();
        $user->syncRoles([$role->value]);

        return $user;
    }

    /** @param array{admin:User,reviewer:User,owner:User,investor:User} $users
     *  @param array{country:Country,governorate:Governorate,city:City} $location
     *  @param array<string,StartupCategory> $categories
     *  @return array{fintech:StartupProject,healthtech:StartupProject,agritech:StartupProject}
     */
    private function seedProjects(array $users, array $location, array $categories): array
    {
        $fintech = $this->upsertProject(
            $users['owner'],
            $users['reviewer'],
            $location,
            $categories['fintech'],
            [
                'slug' => 'simpa-demo-fintech',
                'name_ar' => 'محفظة أعمال ذكية',
                'name_en' => 'Smart Business Wallet',
                'tagline' => 'Cash-flow clarity for small businesses.',
                'short_description' => 'A financial operations platform that helps SMEs control cash flow, invoices and collections.',
                'stage' => 'mvp',
                'completion_percentage' => 82,
                'registered_users' => 2600,
                'monthly_active_users' => 1450,
                'paying_customers' => 180,
                'growth_rate' => 21.5,
                'monthly_revenue' => 14500,
                'annual_revenue' => 174000,
                'monthly_expenses' => 19000,
                'burn_rate' => 4500,
                'runway_months' => 14,
                'tam' => 120000000,
                'sam' => 28000000,
                'som' => 3500000,
                'impact_summary' => 'Improves the survival rate and financial discipline of small businesses.',
                'is_featured' => true,
            ]
        );
        $this->seedFunding($fintech, 250000, 15, 1200000);

        $healthtech = $this->upsertProject(
            $users['owner'],
            $users['reviewer'],
            $location,
            $categories['healthtech'],
            [
                'slug' => 'simpa-demo-healthtech',
                'name_ar' => 'منصة متابعة الرعاية المنزلية',
                'name_en' => 'Home Care Follow-up Platform',
                'tagline' => 'Coordinated follow-up after hospital discharge.',
                'short_description' => 'A care coordination product connecting patients, providers and family caregivers.',
                'stage' => 'pilot',
                'completion_percentage' => 68,
                'registered_users' => 900,
                'monthly_active_users' => 430,
                'paying_customers' => 35,
                'growth_rate' => 12,
                'monthly_revenue' => 6200,
                'annual_revenue' => 74400,
                'monthly_expenses' => 11800,
                'burn_rate' => 5600,
                'runway_months' => 9,
                'tam' => 80000000,
                'sam' => 19000000,
                'som' => 2100000,
                'impact_summary' => 'Reduces missed follow-up actions and improves continuity of care.',
                'is_featured' => false,
            ]
        );
        $this->seedFunding($healthtech, 180000, 18, 820000);

        $agritech = StartupProject::query()->updateOrCreate(
            ['slug' => 'simpa-demo-agritech-draft'],
            [
                'owner_user_id' => $users['owner']->id,
                'primary_category_id' => $categories['agritech']->id,
                'country_id' => $location['country']->id,
                'governorate_id' => $location['governorate']->id,
                'city_id' => $location['city']->id,
                'name_ar' => 'مراقبة الري الذكية',
                'name_en' => 'Smart Irrigation Monitor',
                'short_description' => 'A draft IoT concept for optimizing water usage in farms.',
                'project_type' => 'startup',
                'legal_registration_status' => 'in_progress',
                'customer_type' => 'b2b',
                'stage' => 'prototype',
                'operating_scope' => 'local',
                'status' => 'draft',
                'completion_percentage' => 42,
                'profile_completion_score' => 45,
                'remote_work_supported' => true,
                'financials_private' => true,
            ]
        );
        $agritech->categories()->sync([$categories['agritech']->id]);

        return compact('fintech', 'healthtech', 'agritech');
    }

    /** @param array{country:Country,governorate:Governorate,city:City} $location */
    private function upsertProject(
        User $owner,
        User $reviewer,
        array $location,
        StartupCategory $category,
        array $overrides
    ): StartupProject {
        $base = [
            'owner_user_id' => $owner->id,
            'reviewed_by' => $reviewer->id,
            'primary_category_id' => $category->id,
            'country_id' => $location['country']->id,
            'governorate_id' => $location['governorate']->id,
            'city_id' => $location['city']->id,
            'project_type' => 'startup',
            'legal_registration_status' => 'registered',
            'legal_company_name' => 'SIMPA Demo Ventures LLC',
            'commercial_registration_number' => 'SIMPA-DEMO-001',
            'website_url' => 'https://example.test',
            'presentation_language' => 'ar',
            'problem_statement' => 'Target customers currently rely on fragmented and manual workflows.',
            'problem_audience' => 'Small and medium organizations in the regional market.',
            'problem_size' => 'A recurring operational problem with measurable financial impact.',
            'solution_description' => 'A secure digital platform that centralizes the workflow and provides measurable insights.',
            'solution_workflow' => 'Users onboard, connect their data, operate the workflow and track outcomes from one workspace.',
            'value_proposition' => 'Faster operations, clearer decisions and lower process cost.',
            'competitive_advantage' => 'Localized workflows, bilingual experience and explainable analytics.',
            'defensibility' => 'Domain-specific workflows, accumulated data and integration depth.',
            'current_alternatives' => 'Spreadsheets, messaging applications and disconnected legacy systems.',
            'customer_type' => 'b2b',
            'target_audience' => 'SMEs and growth-stage organizations.',
            'target_market_summary' => 'Regional market with a path to international expansion.',
            'international_expansion' => true,
            'go_to_market_strategy' => 'Direct sales, ecosystem partnerships and focused industry pilots.',
            'customer_acquisition_channels' => 'Partner referrals, content marketing and outbound sales.',
            'completed_work' => 'MVP, pilot customers, onboarding workflow and core analytics.',
            'remaining_work' => 'Scale integrations, expand sales and strengthen compliance controls.',
            'expected_launch_date' => now()->addMonths(3)->toDateString(),
            'retention_rate' => 88,
            'churn_rate' => 4,
            'downloads_count' => 0,
            'transactions_count' => 18500,
            'revenue_model' => 'Subscription and usage-based pricing.',
            'revenue_sources' => 'Monthly subscriptions, onboarding fees and premium analytics.',
            'pricing_summary' => 'Tiered monthly plans for small, medium and enterprise customers.',
            'financials_private' => true,
            'operating_scope' => 'regional',
            'physical_headquarters_required' => false,
            'remote_work_supported' => true,
            'headquarters_location' => 'Damascus, Syria',
            'expansion_regions' => 'Levant and Gulf markets.',
            'status' => 'published',
            'profile_completion_score' => 100,
            'workflow_version' => 1,
            'submitted_at' => now()->subDays(20),
            'reviewed_at' => now()->subDays(18),
            'review_notes' => 'Approved for the SIMPA demonstration environment.',
            'published_at' => now()->subDays(17),
        ];

        $project = StartupProject::query()->updateOrCreate(
            ['slug' => $overrides['slug']],
            array_merge($base, $overrides)
        );
        $project->categories()->sync([$category->id]);

        $project->milestones()->updateOrCreate(
            ['title' => 'Complete product-market validation'],
            [
                'description' => 'Validate the target workflow with paying customers.',
                'target_date' => now()->subMonth()->toDateString(),
                'completed_at' => now()->subMonth()->toDateString(),
                'is_completed' => true,
                'sort_order' => 1,
            ]
        );
        $project->milestones()->updateOrCreate(
            ['title' => 'Expand regional sales'],
            [
                'description' => 'Build a repeatable sales process in two additional markets.',
                'target_date' => now()->addMonths(6)->toDateString(),
                'completed_at' => null,
                'is_completed' => false,
                'sort_order' => 2,
            ]
        );

        return $project;
    }

    private function seedFunding(StartupProject $project, float $amount, float $equity, float $valuation): void
    {
        $funding = $project->fundingRequest()->updateOrCreate(
            ['startup_project_id' => $project->id],
            [
                'amount_requested' => $amount,
                'currency' => 'USD',
                'minimum_investment' => $amount * 0.2,
                'maximum_investment' => $amount * 0.6,
                'round_type' => 'equity',
                'equity_offered_percentage' => $equity,
                'equity_negotiable' => true,
                'minimum_equity_percentage' => max(1, $equity - 5),
                'maximum_equity_percentage' => min(49, $equity + 5),
                'pre_money_valuation' => $valuation,
                'post_money_valuation' => $valuation + $amount,
                'has_existing_investors' => false,
                'previously_raised_amount' => 0,
                'distributed_equity_percentage' => 0,
                'fundraising_deadline' => now()->addMonths(6)->toDateString(),
                'accepts_multiple_investors' => true,
                'maximum_investors' => 4,
                'strategic_investor_required' => true,
                'accepts_foreign_investors' => true,
                'support_needed' => 'Capital, strategic introductions and go-to-market mentorship.',
            ]
        );

        $allocations = [
            [
                'category' => FundingAllocationCategory::PRODUCT_DEVELOPMENT->value,
                'custom_label' => null,
                'percentage' => 40,
            ],
            [
                'category' => FundingAllocationCategory::MARKETING->value,
                'custom_label' => null,
                'percentage' => 20,
            ],
            [
                'category' => FundingAllocationCategory::SALES->value,
                'custom_label' => null,
                'percentage' => 15,
            ],
            [
                'category' => FundingAllocationCategory::OTHER->value,
                'custom_label' => 'Operations',
                'percentage' => 25,
            ],
        ];

        foreach ($allocations as $allocation) {
            $percentage = (float) $allocation['percentage'];

            $funding->allocations()->updateOrCreate(
                ['category' => $allocation['category']],
                [
                    'custom_label' => $allocation['custom_label'],
                    'percentage' => $percentage,
                    'amount' => $amount * ($percentage / 100),
                ]
            );
        }
    }

    /** @param array{country:Country,governorate:Governorate,city:City} $location
     *  @param array<string,StartupCategory> $categories
     */
    private function seedInvestorPreference(User $investor, array $location, array $categories): InvestorPreference
    {
        $preference = InvestorPreference::query()->updateOrCreate(
            ['user_id' => $investor->id],
            [
                'available_amount' => 1000000,
                'currency' => 'USD',
                'min_investment_per_project' => 50000,
                'max_investment_per_project' => 300000,
                'target_projects_count' => 6,
                'remaining_amount' => 850000,
                'investment_frequency' => 'quarterly',
                'can_co_invest' => true,
                'can_lead_round' => true,
                'needs_co_investors' => false,
                'accepts_remote_projects' => true,
                'accepts_international_projects' => true,
                'preferred_team_size_min' => 2,
                'preferred_team_size_max' => 20,
                'min_completion_percentage' => 55,
                'min_annual_revenue' => 50000,
                'min_customers' => 25,
                'min_growth_rate' => 8,
                'requires_mvp' => true,
                'requires_sales' => true,
                'requires_registered_company' => true,
                'target_ownership_percentage' => 15,
                'min_ownership_percentage' => 8,
                'max_ownership_percentage' => 25,
                'ownership_negotiable' => true,
                'min_valuation' => 400000,
                'max_valuation' => 4000000,
                'risk_level' => 'medium',
                'expected_payback_months' => 60,
                'expected_holding_years' => 5,
                'expected_return_percentage' => 28,
                'exit_strategy' => 'flexible',
                'cares_about_impact' => true,
                'board_seat_required' => false,
                'voting_rights_required' => false,
                'decision_participation_required' => true,
                'offers_mentorship' => true,
                'offers_network_access' => true,
                'offers_technical_support' => true,
                'offers_marketing_support' => true,
                'offers_legal_support' => false,
                'exclude_without_mvp' => true,
                'exclude_without_sales' => true,
                'exclude_above_budget' => true,
                'exclude_below_ownership' => true,
                'exclude_non_negotiable' => false,
                'exclude_unregistered_company' => true,
                'excluded_risk_levels' => ['high'],
                'completion_percentage' => 100,
            ]
        );

        $preference->preferredCategories()->sync([
            $categories['fintech']->id => ['priority' => 1],
            $categories['healthtech']->id => ['priority' => 2],
        ]);

        $preference->preferredLocations()->updateOrCreate(
            [
                'country_id' => $location['country']->id,
                'governorate_id' => $location['governorate']->id,
                'city_id' => $location['city']->id,
            ],
            ['priority' => 1]
        );
        $preference->preferredStages()->updateOrCreate(['stage' => 'mvp'], ['priority' => 1]);
        $preference->preferredStages()->updateOrCreate(['stage' => 'pilot'], ['priority' => 2]);
        $preference->preferredFundingTypes()->updateOrCreate(['funding_type' => 'equity'], ['priority' => 1]);

        return $preference;
    }

    /** @param array{fintech:StartupProject,healthtech:StartupProject,agritech:StartupProject} $projects
     *  @return array{fintech:ProjectMatch,healthtech:ProjectMatch}
     */
    private function seedMatches(User $investor, InvestorPreference $preference, array $projects): array
    {
        $fintech = $this->upsertMatch(
            $projects['fintech'],
            $investor,
            $preference,
            92.50,
            ['Strong category, budget, stage and traction alignment.'],
            ['The requested governance rights are still open for discussion.'],
            ['Schedule an introductory meeting and open the data room.']
        );
        $healthtech = $this->upsertMatch(
            $projects['healthtech'],
            $investor,
            $preference,
            76.00,
            ['Preferred category and acceptable round size.'],
            ['Traction and revenue are below the investor primary target.'],
            ['Validate sales growth and clarify the regulatory expansion plan.']
        );

        return compact('fintech', 'healthtech');
    }

    private function upsertMatch(
        StartupProject $project,
        User $investor,
        InvestorPreference $preference,
        float $score,
        array $strengths,
        array $weaknesses,
        array $suggestions
    ): ProjectMatch {
        $match = ProjectMatch::query()->updateOrCreate(
            ['startup_project_id' => $project->id, 'investor_user_id' => $investor->id],
            [
                'investor_preference_id' => $preference->id,
                'score' => $score,
                'is_eligible' => true,
                'has_exclusions' => false,
                'exclusion_reasons' => [],
                'strengths' => $strengths,
                'weaknesses' => $weaknesses,
                'suggestions' => $suggestions,
                'algorithm_version' => 'weighted-v1',
                'calculated_at' => now(),
                'expires_at' => now()->addDays(30),
            ]
        );

        $criteria = [
            ['category', 100, 20, 'matched'],
            ['stage', 100, 10, 'matched'],
            ['amount', 95, 15, 'matched'],
            ['deal_terms', 85, 15, 'partial'],
            ['location', 100, 10, 'matched'],
            ['traction', max(50, $score - 8), 10, $score >= 85 ? 'matched' : 'partial'],
            ['team', 85, 10, 'matched'],
            ['risk_conditions', 90, 5, 'matched'],
            ['strategic_value', 95, 5, 'matched'],
        ];

        foreach ($criteria as [$criterion, $rawScore, $weight, $status]) {
            MatchScoreDetail::query()->updateOrCreate(
                ['project_match_id' => $match->id, 'criterion_key' => $criterion],
                [
                    'raw_score' => $rawScore,
                    'weight' => $weight,
                    'weighted_score' => $rawScore * ($weight / 100),
                    'status' => $status,
                    'explanation_ar' => 'تم احتساب هذا المعيار ضمن سيناريو العرض التجريبي.',
                    'explanation_en' => 'This criterion was calculated for the demonstration scenario.',
                    'evidence' => ['source' => 'demo-seeder'],
                ]
            );
        }

        return $match;
    }

    /** @param array{admin:User,reviewer:User,owner:User,investor:User} $users
     *  @return array{interest:InvestmentInterest,offer:InvestmentOffer,deal:Deal}
     */
    private function seedInvestmentWorkflow(array $users, StartupProject $project, ProjectMatch $match): array
    {
        $interest = InvestmentInterest::query()->updateOrCreate(
            ['investor_user_id' => $users['investor']->id, 'startup_project_id' => $project->id],
            [
                'project_match_id' => $match->id,
                'status' => 'accepted',
                'intro_message' => 'I would like to explore this opportunity and understand the regional growth plan.',
                'interest_reason' => 'Strong fit with the investment thesis and demonstrated early traction.',
                'proposed_amount' => 150000,
                'currency' => 'USD',
                'proposed_equity_percentage' => 10,
                'support_types' => ['capital', 'mentorship', 'network'],
                'meeting_requested' => true,
                'documents_requested' => true,
                'expires_at' => now()->addDays(21),
                'viewed_at' => now()->subDays(10),
                'responded_at' => now()->subDays(9),
            ]
        );

        $offer = InvestmentOffer::query()->updateOrCreate(
            [
                'investment_interest_id' => $interest->id,
                'startup_project_id' => $project->id,
                'investor_user_id' => $users['investor']->id,
            ],
            [
                'current_version_number' => 2,
                'status' => 'accepted',
                'currency' => 'USD',
                'expires_at' => now()->addDays(30),
                'accepted_at' => now()->subDays(3),
                'rejected_at' => null,
            ]
        );

        $version1 = InvestmentOfferVersion::query()->updateOrCreate(
            ['investment_offer_id' => $offer->id, 'version_number' => 1],
            [
                'created_by_user_id' => $users['investor']->id,
                'amount' => 140000,
                'equity_percentage' => 11,
                'proposed_valuation' => 1270000,
                'investment_type' => 'equity',
                'payment_schedule' => [['milestone' => 'Signing', 'percentage' => 100]],
                'conditions' => 'Completion of legal and financial due diligence.',
                'rights' => ['information_rights', 'pro_rata_rights'],
                'board_seat' => false,
                'voting_rights' => false,
                'protection_terms' => 'Standard minority investor protections.',
                'exit_strategy' => 'flexible',
                'notes' => 'Initial investor proposal.',
                'created_at' => now()->subDays(8),
            ]
        );

        $version2 = InvestmentOfferVersion::query()->updateOrCreate(
            ['investment_offer_id' => $offer->id, 'version_number' => 2],
            [
                'created_by_user_id' => $users['owner']->id,
                'amount' => 150000,
                'equity_percentage' => 10,
                'proposed_valuation' => 1350000,
                'investment_type' => 'equity',
                'payment_schedule' => [['milestone' => 'Signing', 'percentage' => 60], ['milestone' => 'Expansion KPI', 'percentage' => 40]],
                'conditions' => 'Completion of due diligence and execution of the final agreements.',
                'rights' => ['information_rights', 'pro_rata_rights'],
                'board_seat' => false,
                'voting_rights' => false,
                'protection_terms' => 'Mutually agreed minority investor protections.',
                'exit_strategy' => 'flexible',
                'notes' => 'Accepted counter-offer.',
                'created_at' => now()->subDays(3),
            ]
        );

        $thread = NegotiationThread::query()->updateOrCreate(
            ['investment_offer_id' => $offer->id],
            ['status' => 'accepted', 'waiting_for_user_id' => null]
        );
        NegotiationMessage::query()->firstOrCreate(
            [
                'negotiation_thread_id' => $thread->id,
                'sender_user_id' => $users['investor']->id,
                'offer_version_id' => $version1->id,
                'body' => 'Initial investment offer submitted.',
            ],
            ['type' => 'offer_version', 'metadata' => ['demo' => true]]
        );
        NegotiationMessage::query()->firstOrCreate(
            [
                'negotiation_thread_id' => $thread->id,
                'sender_user_id' => $users['owner']->id,
                'offer_version_id' => $version2->id,
                'body' => 'Counter-offer accepted by both parties.',
            ],
            ['type' => 'offer_version', 'metadata' => ['demo' => true]]
        );

        $deal = Deal::query()->updateOrCreate(
            ['investment_offer_id' => $offer->id],
            [
                'startup_project_id' => $project->id,
                'investor_user_id' => $users['investor']->id,
                'status' => 'due_diligence',
                'agreed_amount' => 150000,
                'agreed_equity_percentage' => 10,
                'currency' => 'USD',
                'opened_at' => now()->subDays(3),
                'closed_at' => null,
                'cancelled_at' => null,
            ]
        );

        foreach ([
            [$users['owner'], 'startup_owner'],
            [$users['investor'], 'investor'],
        ] as [$user, $role]) {
            DealParticipant::query()->updateOrCreate(
                ['deal_id' => $deal->id, 'user_id' => $user->id],
                ['role' => $role, 'permissions' => ['view', 'collaborate']]
            );
        }

        DealStageHistory::query()->firstOrCreate(
            ['deal_id' => $deal->id, 'to_status' => 'new'],
            ['changed_by_user_id' => $users['owner']->id, 'from_status' => null, 'notes' => 'Deal created from accepted offer.', 'created_at' => now()->subDays(3)]
        );
        DealStageHistory::query()->firstOrCreate(
            ['deal_id' => $deal->id, 'to_status' => 'due_diligence'],
            ['changed_by_user_id' => $users['investor']->id, 'from_status' => 'nda_signed', 'notes' => 'Due diligence workspace opened.', 'created_at' => now()->subDay()]
        );

        return compact('interest', 'offer', 'deal');
    }

    /** @param array{admin:User,reviewer:User,owner:User,investor:User} $users
     *  @param array{interest:InvestmentInterest,offer:InvestmentOffer,deal:Deal} $workflow
     */
    private function seedCollaboration(array $users, StartupProject $project, array $workflow): void
    {
        $room = DataRoom::query()->updateOrCreate(
            ['startup_project_id' => $project->id],
            ['owner_user_id' => $users['owner']->id, 'is_active' => true]
        );
        DataRoomFolder::query()->updateOrCreate(
            ['data_room_id' => $room->id, 'parent_id' => null, 'name' => 'Legal'],
            ['sort_order' => 1]
        );
        DataRoomFolder::query()->updateOrCreate(
            ['data_room_id' => $room->id, 'parent_id' => null, 'name' => 'Financial'],
            ['sort_order' => 2]
        );
        DataRoomPermission::query()->updateOrCreate(
            ['data_room_id' => $room->id, 'user_id' => $users['investor']->id],
            [
                'can_view' => true,
                'can_download' => true,
                'expires_at' => now()->addDays(30),
                'granted_by_user_id' => $users['owner']->id,
            ]
        );

        $meeting = Meeting::query()->updateOrCreate(
            ['deal_id' => $workflow['deal']->id, 'organized_by_user_id' => $users['owner']->id],
            [
                'startup_project_id' => $project->id,
                'type' => 'online',
                'status' => 'scheduled',
                'scheduled_at' => now()->addDays(3)->setTime(11, 0),
                'duration_minutes' => 45,
                'meeting_url' => 'https://meet.example.test/simpa-demo',
                'location' => null,
                'agenda' => 'Review due diligence questions and agree on the next legal steps.',
                'summary' => null,
                'next_actions' => 'Prepare financial model and legal checklist.',
            ]
        );
        foreach ([$users['owner'], $users['investor']] as $user) {
            MeetingParticipant::query()->updateOrCreate(
                ['meeting_id' => $meeting->id, 'user_id' => $user->id],
                ['response' => 'accepted']
            );
        }

        $conversation = Conversation::query()->updateOrCreate(
            ['deal_id' => $workflow['deal']->id],
            [
                'startup_project_id' => $project->id,
                'status' => 'active',
                'last_message_at' => now(),
            ]
        );
        foreach ([$users['owner'], $users['investor']] as $user) {
            ConversationParticipant::query()->updateOrCreate(
                ['conversation_id' => $conversation->id, 'user_id' => $user->id],
                ['last_read_at' => now(), 'archived_at' => null, 'blocked_at' => null]
            );
        }
        Message::query()->firstOrCreate(
            ['conversation_id' => $conversation->id, 'sender_user_id' => $users['investor']->id, 'body' => 'The due diligence checklist is ready for review.'],
            ['type' => 'text']
        );
        Message::query()->firstOrCreate(
            ['conversation_id' => $conversation->id, 'sender_user_id' => $users['owner']->id, 'body' => 'Thank you. The financial and legal folders are now available.'],
            ['type' => 'text']
        );
    }

    /** @param array{admin:User,reviewer:User,owner:User,investor:User} $users */
    private function seedComplaint(array $users, StartupProject $project): void
    {
        Complaint::query()->firstOrCreate(
            [
                'reported_by_user_id' => $users['investor']->id,
                'title' => 'Demo review request for a public project field',
            ],
            [
                'assigned_to_user_id' => $users['reviewer']->id,
                'type' => 'startup',
                'subject_type' => StartupProject::class,
                'subject_id' => $project->id,
                'status' => 'under_review',
                'description' => 'Demonstration complaint used to validate the administration workflow.',
                'resolution' => null,
                'resolved_at' => null,
            ]
        );
    }
}
