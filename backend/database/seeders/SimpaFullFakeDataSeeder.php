<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\AccountStatus;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Modules\AuditLogs\Models\AuditLog;
use Modules\Categories\Models\StartupCategory;
use Modules\Conversations\Models\Conversation;
use Modules\Conversations\Models\Message;
use Modules\Conversations\Models\MessageAttachment;
use Modules\DataRooms\Models\DataRoom;
use Modules\DataRooms\Models\DataRoomAccessRequest;
use Modules\DataRooms\Models\DataRoomFile;
use Modules\DataRooms\Models\DataRoomFileActivity;
use Modules\DataRooms\Models\DataRoomFolder;
use Modules\Deals\Models\Deal;
use Modules\Deals\Models\DealDocument;
use Modules\Deals\Models\DealPayment;
use Modules\InvestmentPreferences\Models\InvestorExcludedLocation;
use Modules\InvestmentPreferences\Models\InvestorPreference;
use Modules\Locations\Models\City;
use Modules\Locations\Models\Country;
use Modules\Locations\Models\Governorate;
use Modules\Matching\Enums\MatchCriterion;
use Modules\Matching\Models\MatchSetting;
use Modules\Meetings\Models\Meeting;
use Modules\Meetings\Models\MeetingNote;
use Modules\Profiles\Models\UserProfile;
use Modules\StartupDocuments\Models\StartupDocument;
use Modules\StartupTeams\Models\StartupTeamInvitation;
use Modules\StartupTeams\Models\StartupTeamMember;
use Modules\Startups\Models\StartupCompetitor;
use Modules\Startups\Models\StartupFinancial;
use Modules\Startups\Models\StartupMarket;
use Modules\Startups\Models\StartupMetric;
use Modules\Startups\Models\StartupOwnership;
use Modules\Startups\Models\StartupPartnership;
use Modules\Startups\Models\StartupProject;
use Modules\Startups\Models\StartupProjectLink;
use Modules\Startups\Models\StartupStatusHistory;
use Modules\Startups\Models\StartupTag;
use Modules\Support\Models\SupportMessage;
use Modules\Support\Models\SupportTicket;
use Modules\Verification\Models\IdentityVerification;
use Modules\Verification\Models\VerificationDocument;
use Spatie\Permission\Models\Role;

final class SimpaFullFakeDataSeeder extends Seeder
{
    use WithoutModelEvents;

    private const PASSWORD = 'Password123!';

    /** @var list<string> */
    private const DOMAIN_TABLES = [
        'users', 'user_profiles', 'startup_owner_profiles', 'investor_profiles',
        'countries', 'governorates', 'cities', 'startup_categories',
        'identity_verifications', 'verification_documents', 'notifications', 'audit_logs',
        'startup_projects', 'startup_project_categories', 'startup_tags', 'startup_project_tags',
        'startup_milestones', 'startup_funding_requests', 'startup_funding_allocations',
        'startup_documents', 'startup_status_histories', 'startup_team_members',
        'startup_team_invitations', 'startup_metrics', 'startup_financials',
        'startup_competitors', 'startup_markets', 'startup_partnerships',
        'startup_ownerships', 'startup_project_links',
        'investor_preferences', 'investor_preferred_categories', 'investor_excluded_categories',
        'investor_preferred_locations', 'investor_excluded_locations',
        'investor_preferred_stages', 'investor_preferred_funding_types',
        'match_settings', 'project_matches', 'match_score_details',
        'investment_interests', 'investment_offers', 'investment_offer_versions',
        'negotiation_threads', 'negotiation_messages',
        'deals', 'deal_stage_histories', 'deal_participants', 'deal_documents', 'deal_payments',
        'data_rooms', 'data_room_folders', 'data_room_files', 'data_room_access_requests',
        'data_room_permissions', 'data_room_file_activities',
        'meetings', 'meeting_participants', 'meeting_notes',
        'conversations', 'conversation_participants', 'messages', 'message_attachments',
        'complaints', 'support_tickets', 'support_messages',
        'roles', 'permissions', 'model_has_roles', 'role_has_permissions',
    ];

    public function run(): void
    {
        if (app()->environment('production') && ! filter_var(env('SIMPA_ALLOW_FAKE_DATA', false), FILTER_VALIDATE_BOOL)) {
            throw new \RuntimeException(
                'Fake-data seeding is blocked in production. Set SIMPA_ALLOW_FAKE_DATA=true only for a controlled demo environment.'
            );
        }

        $this->call([
            RolePermissionSeeder::class,
            LocationSeeder::class,
            StartupCategorySeeder::class,
            SimpaDemoSeeder::class,
        ]);

        DB::transaction(function (): void {
            $admin = User::query()->where('email', 'admin@simpa.test')->firstOrFail();
            $reviewer = User::query()->where('email', 'reviewer@simpa.test')->firstOrFail();
            $owner = User::query()->where('email', 'owner@simpa.test')->firstOrFail();
            $investor = User::query()->where('email', 'investor@simpa.test')->firstOrFail();

            $supportAgent = $this->upsertAdminTeamUser(
                'SIMPA Support Agent',
                'support@simpa.test',
                'support_agent',
                'Customer Support Specialist'
            );
            $analyst = $this->upsertAdminTeamUser(
                'SIMPA Platform Analyst',
                'analyst@simpa.test',
                'platform_analyst',
                'Platform Data Analyst'
            );

            $project = StartupProject::query()->where('slug', 'simpa-demo-fintech')->firstOrFail();
            $draftProject = StartupProject::query()->where('slug', 'simpa-demo-agritech-draft')->firstOrFail();
            $preference = InvestorPreference::query()->where('user_id', $investor->id)->firstOrFail();
            $deal = Deal::query()->where('startup_project_id', $project->id)->firstOrFail();
            $room = DataRoom::query()->where('startup_project_id', $project->id)->firstOrFail();
            $meeting = Meeting::query()->where('deal_id', $deal->id)->firstOrFail();
            $conversation = Conversation::query()->where('deal_id', $deal->id)->firstOrFail();

            $location = [
                'country' => Country::query()->where('iso2', 'SY')->firstOrFail(),
                'governorate' => Governorate::query()->where('code', 'DAM')->firstOrFail(),
                'city' => City::query()->where('name_en', 'Damascus')->firstOrFail(),
            ];

            $this->seedVerificationData($owner, $investor, $reviewer);
            $this->seedStartupExpansionData($project, $draftProject, $owner, $location);
            $this->seedInvestorExclusionsAndMatchSettings($preference, $admin, $location);
            $this->seedDealAndDataRoomData($deal, $room, $owner, $investor);
            $this->seedMeetingAndConversationData($meeting, $conversation, $owner, $investor);
            $this->seedSupportData($owner, $investor, $supportAgent, $admin);
            $this->seedNotificationsAndAuditLogs($admin, $reviewer, $owner, $investor, $supportAgent, $analyst, $project, $deal);
        });

        $this->assertDomainCoverage();
        $this->printAccounts();
    }

    private function upsertAdminTeamUser(string $name, string $email, string $roleName, string $jobTitle): User
    {
        Role::findOrCreate($roleName, 'web');

        $user = User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make(self::PASSWORD),
                'status' => AccountStatus::ACTIVE,
                'email_verified_at' => now(),
            ]
        );
        $user->forceFill(['email_verified_at' => now()])->save();
        $user->syncRoles([$roleName]);

        $country = Country::query()->where('iso2', 'SY')->first();
        $governorate = Governorate::query()->where('code', 'DAM')->first();
        $city = City::query()->where('name_en', 'Damascus')->first();

        UserProfile::query()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'nationality_country_id' => $country?->id,
                'residence_country_id' => $country?->id,
                'governorate_id' => $governorate?->id,
                'city_id' => $city?->id,
                'phone_country_code' => '+963',
                'phone_number' => $roleName === 'support_agent' ? '944000001' : '944000002',
                'general_address' => 'Damascus, Syria',
                'job_title' => $jobTitle,
                'bio' => 'SIMPA internal team demonstration account.',
                'years_experience' => 5,
                'preferred_language' => 'ar',
                'communication_preferences' => ['email' => true, 'in_app' => true],
                'completion_percentage' => 100,
                'phone_verified_at' => now(),
            ]
        );

        return $user;
    }

    private function seedVerificationData(User $owner, User $investor, User $reviewer): void
    {
        foreach ([
            [$owner, 'startup_owner', 'verified', 'commercial_registration'],
            [$investor, 'investor', 'verified', 'investment_capacity_proof'],
        ] as [$user, $type, $status, $documentType]) {
            $verification = IdentityVerification::query()->updateOrCreate(
                ['user_id' => $user->id, 'type' => $type],
                [
                    'status' => $status,
                    'reviewer_id' => $reviewer->id,
                    'metadata' => ['source' => 'full-fake-data', 'risk_score' => 8],
                    'submitted_at' => now()->subDays(12),
                    'reviewed_at' => now()->subDays(10),
                    'expires_at' => now()->addYear(),
                ]
            );

            $path = "demo/verifications/{$user->id}/{$documentType}.pdf";
            $this->putDemoPdf($path, "SIMPA verification document for {$user->email}");

            VerificationDocument::query()->updateOrCreate(
                [
                    'verification_id' => $verification->id,
                    'user_id' => $user->id,
                    'document_type' => $documentType,
                ],
                [
                    'original_name' => $documentType.'.pdf',
                    'stored_name' => basename($path),
                    'disk' => 'local',
                    'path' => $path,
                    'mime_type' => 'application/pdf',
                    'size_bytes' => Storage::disk('local')->size($path),
                    'checksum_sha256' => hash('sha256', Storage::disk('local')->get($path)),
                    'version' => 1,
                ]
            );
        }
    }

    /** @param array{country:Country,governorate:Governorate,city:City} $location */
    private function seedStartupExpansionData(StartupProject $project, StartupProject $draftProject, User $owner, array $location): void
    {
        $tags = [
            ['name' => 'SaaS', 'slug' => 'saas'],
            ['name' => 'B2B', 'slug' => 'b2b'],
            ['name' => 'Artificial Intelligence', 'slug' => 'artificial-intelligence'],
        ];
        $tagIds = [];
        foreach ($tags as $tagData) {
            $tagIds[] = StartupTag::query()->updateOrCreate(['slug' => $tagData['slug']], $tagData)->id;
        }
        $project->tags()->syncWithoutDetaching($tagIds);
        $draftProject->tags()->syncWithoutDetaching([$tagIds[2]]);

        foreach ([
            ['type' => 'website', 'title' => 'Product website', 'url' => 'https://example.test/smart-wallet', 'sort_order' => 1],
            ['type' => 'demo', 'title' => 'Interactive demo', 'url' => 'https://demo.example.test/smart-wallet', 'sort_order' => 2],
            ['type' => 'video', 'title' => 'Two-minute pitch', 'url' => 'https://video.example.test/smart-wallet', 'sort_order' => 3],
            ['type' => 'repository', 'title' => 'Technical repository', 'url' => 'https://github.com/example/smart-wallet', 'sort_order' => 4],
        ] as $linkData) {
            StartupProjectLink::query()->updateOrCreate(
                ['startup_project_id' => $project->id, 'type' => $linkData['type']],
                $linkData + ['startup_project_id' => $project->id, 'is_public' => true]
            );
        }

        $member = StartupTeamMember::query()->updateOrCreate(
            ['startup_project_id' => $project->id, 'email' => 'cto.demo@simpa.test'],
            [
                'user_id' => null,
                'invited_by' => $owner->id,
                'full_name' => 'Demo CTO',
                'phone' => '+963944001100',
                'job_title' => 'Chief Technology Officer',
                'project_role' => 'Technical co-founder',
                'experience_years' => 9,
                'experience_summary' => 'Backend, cloud infrastructure and information security.',
                'skills' => ['Laravel', 'React', 'Cloud', 'Security'],
                'linkedin_url' => 'https://linkedin.com/in/demo-cto',
                'ownership_percentage' => 18,
                'is_full_time' => true,
                'joined_at' => now()->subYears(2)->toDateString(),
                'bio' => 'Responsible for the technical roadmap and engineering team.',
                'status' => 'invited',
                'permissions' => ['project.view', 'project.update', 'metrics.manage'],
                'accepted_at' => null,
            ]
        );

        StartupTeamInvitation::query()->updateOrCreate(
            ['token_hash' => hash('sha256', 'simpa-demo-team-invitation')],
            [
                'startup_project_id' => $project->id,
                'startup_team_member_id' => $member->id,
                'invited_by' => $owner->id,
                'email' => $member->email,
                'expires_at' => now()->addDays(14),
                'accepted_at' => null,
                'revoked_at' => null,
            ]
        );

        foreach ([
            ['metric_key' => 'registered_users', 'label' => 'Registered users', 'value' => 2600, 'unit' => 'users'],
            ['metric_key' => 'monthly_active_users', 'label' => 'Monthly active users', 'value' => 1450, 'unit' => 'users'],
            ['metric_key' => 'paying_customers', 'label' => 'Paying customers', 'value' => 180, 'unit' => 'customers'],
            ['metric_key' => 'growth_rate', 'label' => 'Monthly growth', 'value' => 21.5, 'unit' => 'percent'],
            ['metric_key' => 'mrr', 'label' => 'Monthly recurring revenue', 'value' => 14500, 'unit' => 'USD'],
        ] as $metricData) {
            StartupMetric::query()->updateOrCreate(
                ['startup_project_id' => $project->id, 'metric_key' => $metricData['metric_key'], 'period_end' => now()->endOfMonth()->toDateString()],
                $metricData + [
                    'startup_project_id' => $project->id,
                    'period_start' => now()->startOfMonth()->toDateString(),
                    'period_end' => now()->endOfMonth()->toDateString(),
                    'recorded_at' => now(),
                    'is_public' => true,
                    'notes' => 'Generated for the SIMPA full demo dataset.',
                ]
            );
        }

        for ($month = 2; $month >= 0; $month--) {
            $start = now()->subMonths($month)->startOfMonth();
            $end = now()->subMonths($month)->endOfMonth();
            $revenue = 10500 + ((2 - $month) * 2000);
            StartupFinancial::query()->updateOrCreate(
                [
                    'startup_project_id' => $project->id,
                    'period_type' => 'monthly',
                    'period_start' => $start->toDateString(),
                    'period_end' => $end->toDateString(),
                ],
                [
                    'currency' => 'USD',
                    'revenue' => $revenue,
                    'cost_of_goods_sold' => 2200,
                    'gross_profit' => $revenue - 2200,
                    'operating_expenses' => 9000,
                    'net_profit_loss' => $revenue - 11200,
                    'cash_balance' => 180000 - ($month * 5000),
                    'burn_rate' => 4500,
                    'runway_months' => 14,
                    'cac' => 95,
                    'ltv' => 1250,
                    'gross_margin' => 78,
                    'visibility' => 'approved_investors',
                    'source' => 'Demo management accounts',
                    'is_audited' => false,
                    'notes' => 'Synthetic monthly financial record.',
                ]
            );
        }

        foreach ([
            ['name' => 'Regional Ledger Cloud', 'competitor_type' => 'direct', 'estimated_market_share' => 12, 'sort_order' => 1],
            ['name' => 'Spreadsheet workflows', 'competitor_type' => 'substitute', 'estimated_market_share' => 45, 'sort_order' => 2],
        ] as $competitorData) {
            StartupCompetitor::query()->updateOrCreate(
                ['startup_project_id' => $project->id, 'name' => $competitorData['name']],
                $competitorData + [
                    'startup_project_id' => $project->id,
                    'website_url' => 'https://competitor.example.test',
                    'strengths' => 'Existing market awareness.',
                    'weaknesses' => 'Limited localization and fragmented user experience.',
                    'differentiation' => 'Arabic-first workflows and integrated analytics.',
                    'is_public' => true,
                ]
            );
        }

        foreach ([
            ['market_name' => 'Syrian SME market', 'entry_type' => 'current', 'priority' => 1, 'status' => 'active'],
            ['market_name' => 'Gulf SME market', 'entry_type' => 'expansion', 'priority' => 2, 'status' => 'planned'],
        ] as $marketData) {
            StartupMarket::query()->updateOrCreate(
                ['startup_project_id' => $project->id, 'market_name' => $marketData['market_name']],
                $marketData + [
                    'startup_project_id' => $project->id,
                    'country_id' => $location['country']->id,
                    'governorate_id' => $location['governorate']->id,
                    'city_id' => $location['city']->id,
                    'customer_segment' => 'Small and medium businesses',
                    'estimated_size' => 28000000,
                    'currency' => 'USD',
                    'entry_strategy' => 'Channel partnerships and direct sales.',
                    'is_public' => true,
                ]
            );
        }

        StartupPartnership::query()->updateOrCreate(
            ['startup_project_id' => $project->id, 'partner_name' => 'Demo Banking Partner'],
            [
                'partner_type' => 'distribution',
                'status' => 'active',
                'website_url' => 'https://partner.example.test',
                'started_at' => now()->subMonths(8)->toDateString(),
                'ended_at' => null,
                'summary' => 'Joint onboarding pilot for SME customers.',
                'value_provided' => 'Distribution access and payment integration.',
                'strategic_value' => 'Accelerates customer acquisition and trust.',
                'is_public' => true,
            ]
        );

        StartupOwnership::query()->updateOrCreate(
            ['startup_project_id' => $project->id, 'holder_name' => $owner->name],
            [
                'holder_user_id' => $owner->id,
                'holder_type' => 'founder',
                'ownership_percentage' => 82,
                'shares_count' => 820000,
                'share_class' => 'Common',
                'has_voting_rights' => true,
                'has_board_seat' => true,
                'acquired_at' => now()->subYears(2)->toDateString(),
                'notes' => 'Founder ownership before the current fundraising round.',
            ]
        );
        StartupOwnership::query()->updateOrCreate(
            ['startup_project_id' => $project->id, 'holder_name' => 'Employee Option Pool'],
            [
                'holder_user_id' => null,
                'holder_type' => 'option_pool',
                'ownership_percentage' => 18,
                'shares_count' => 180000,
                'share_class' => 'Options',
                'has_voting_rights' => false,
                'has_board_seat' => false,
                'acquired_at' => now()->subYear()->toDateString(),
                'notes' => 'Reserved for current and future team members.',
            ]
        );

        foreach ([
            ['type' => 'pitch_deck', 'name' => 'Investor Pitch Deck', 'privacy_level' => 'matched_investors'],
            ['type' => 'feasibility_study', 'name' => 'Feasibility Study', 'privacy_level' => 'access_approval_required'],
            ['type' => 'financial_model', 'name' => 'Three-year Financial Model', 'privacy_level' => 'nda_required'],
            ['type' => 'market_research', 'name' => 'Market Research Summary', 'privacy_level' => 'public'],
        ] as $index => $documentData) {
            $path = 'demo/startups/'.$project->id.'/'.($index + 1).'-'.str_replace('_', '-', $documentData['type']).'.pdf';
            $this->putDemoPdf($path, $documentData['name']);
            StartupDocument::query()->updateOrCreate(
                ['startup_project_id' => $project->id, 'type' => $documentData['type'], 'name' => $documentData['name']],
                [
                    'uploader_user_id' => $owner->id,
                    'original_name' => basename($path),
                    'description' => 'Synthetic document for product demonstration and access-control testing.',
                    'disk' => 'local',
                    'path' => $path,
                    'mime_type' => 'application/pdf',
                    'size_bytes' => Storage::disk('local')->size($path),
                    'privacy_level' => $documentData['privacy_level'],
                    'requires_nda' => $documentData['privacy_level'] === 'nda_required',
                    'is_downloadable' => true,
                    'version' => 1,
                    'checksum_sha256' => hash('sha256', Storage::disk('local')->get($path)),
                ]
            );
        }

        foreach ([
            [null, 'draft', 'Project draft created.'],
            ['draft', 'pending_review', 'Project submitted for review.'],
            ['pending_review', 'published', 'Project approved and published.'],
        ] as [$from, $to, $reason]) {
            StartupStatusHistory::query()->updateOrCreate(
                ['startup_project_id' => $project->id, 'to_status' => $to],
                [
                    'actor_user_id' => $owner->id,
                    'from_status' => $from,
                    'reason' => $reason,
                    'metadata' => ['source' => 'full-fake-data'],
                    'created_at' => now()->subDays($to === 'published' ? 17 : 20),
                ]
            );
        }
    }

    /** @param array{country:Country,governorate:Governorate,city:City} $location */
    private function seedInvestorExclusionsAndMatchSettings(InvestorPreference $preference, User $admin, array $location): void
    {
        $excludedCategory = StartupCategory::query()->where('slug', 'agritech')->firstOrFail();
        $preference->excludedCategories()->syncWithoutDetaching([$excludedCategory->id]);

        InvestorExcludedLocation::query()->updateOrCreate(
            [
                'investor_preference_id' => $preference->id,
                'country_id' => $location['country']->id,
                'governorate_id' => null,
                'city_id' => null,
            ],
            []
        );

        $settings = [
            MatchCriterion::CATEGORY->value => ['توافق المجال', 'Category alignment', 20],
            MatchCriterion::STAGE->value => ['توافق المرحلة', 'Stage alignment', 10],
            MatchCriterion::AMOUNT->value => ['توافق مبلغ الاستثمار', 'Investment amount fit', 15],
            MatchCriterion::DEAL_TERMS->value => ['توافق شروط الصفقة', 'Deal terms fit', 15],
            MatchCriterion::LOCATION->value => ['توافق الموقع', 'Location alignment', 10],
            MatchCriterion::TRACTION->value => ['مؤشرات النمو', 'Traction', 10],
            MatchCriterion::TEAM->value => ['قوة الفريق', 'Team strength', 10],
            MatchCriterion::RISK_CONDITIONS->value => ['شروط المخاطر', 'Risk conditions', 5],
            MatchCriterion::STRATEGIC_VALUE->value => ['القيمة الاستراتيجية', 'Strategic value', 5],
        ];

        $sort = 1;
        foreach ($settings as $key => [$labelAr, $labelEn, $weight]) {
            MatchSetting::query()->updateOrCreate(
                ['key' => $key],
                [
                    'label_ar' => $labelAr,
                    'label_en' => $labelEn,
                    'weight' => $weight,
                    'is_enabled' => true,
                    'sort_order' => $sort++,
                    'configuration' => ['source' => 'full-fake-data'],
                    'updated_by' => $admin->id,
                ]
            );
        }
    }

    private function seedDealAndDataRoomData(Deal $deal, DataRoom $room, User $owner, User $investor): void
    {
        foreach ([
            ['type' => 'nda', 'name' => 'signed-nda.pdf', 'signed' => true],
            ['type' => 'term_sheet', 'name' => 'term-sheet.pdf', 'signed' => false],
        ] as $documentData) {
            $path = 'demo/deals/'.$deal->id.'/'.$documentData['name'];
            $this->putDemoPdf($path, $documentData['name']);
            DealDocument::query()->updateOrCreate(
                ['deal_id' => $deal->id, 'type' => $documentData['type']],
                [
                    'uploaded_by_user_id' => $owner->id,
                    'disk' => 'local',
                    'path' => $path,
                    'original_name' => $documentData['name'],
                    'mime_type' => 'application/pdf',
                    'size_bytes' => Storage::disk('local')->size($path),
                    'sha256' => hash('sha256', Storage::disk('local')->get($path)),
                    'signed_at' => $documentData['signed'] ? now()->subDays(2) : null,
                ]
            );
        }

        DealPayment::query()->updateOrCreate(
            ['deal_id' => $deal->id, 'reference' => 'SIMPA-DEMO-PAYMENT-001'],
            [
                'recorded_by_user_id' => $investor->id,
                'amount' => 60000,
                'currency' => 'USD',
                'status' => 'confirmed',
                'paid_at' => now()->subDay(),
                'notes' => 'First milestone payment in the demonstration deal.',
            ]
        );

        $folder = DataRoomFolder::query()->firstOrCreate(
            ['data_room_id' => $room->id, 'parent_id' => null, 'name' => 'Legal'],
            ['sort_order' => 1]
        );
        $filePath = 'demo/data-rooms/'.$room->id.'/legal/company-registration.pdf';
        $this->putDemoPdf($filePath, 'Company registration and legal overview');
        $file = DataRoomFile::query()->updateOrCreate(
            ['data_room_folder_id' => $folder->id, 'original_name' => 'company-registration.pdf'],
            [
                'uploaded_by_user_id' => $owner->id,
                'disk' => 'local',
                'path' => $filePath,
                'mime_type' => 'application/pdf',
                'size_bytes' => Storage::disk('local')->size($filePath),
                'sha256' => hash('sha256', Storage::disk('local')->get($filePath)),
                'version' => 1,
                'download_allowed' => true,
                'nda_required' => true,
            ]
        );

        DataRoomAccessRequest::query()->updateOrCreate(
            ['data_room_id' => $room->id, 'investor_user_id' => $investor->id],
            [
                'status' => 'approved',
                'message' => 'Access requested for financial and legal due diligence.',
                'reviewed_by_user_id' => $owner->id,
                'reviewed_at' => now()->subDays(2),
                'expires_at' => now()->addDays(30),
            ]
        );

        foreach ([
            ['activity_type' => 'uploaded', 'user_id' => $owner->id],
            ['activity_type' => 'viewed', 'user_id' => $investor->id],
            ['activity_type' => 'downloaded', 'user_id' => $investor->id],
        ] as $index => $activityData) {
            DataRoomFileActivity::query()->firstOrCreate(
                [
                    'data_room_file_id' => $file->id,
                    'user_id' => $activityData['user_id'],
                    'activity_type' => $activityData['activity_type'],
                ],
                ['ip_address' => '127.0.0.1', 'created_at' => now()->subHours(3 - $index)]
            );
        }
    }

    private function seedMeetingAndConversationData(Meeting $meeting, Conversation $conversation, User $owner, User $investor): void
    {
        MeetingNote::query()->updateOrCreate(
            ['meeting_id' => $meeting->id, 'user_id' => $owner->id],
            ['body' => 'Prepare the updated cap table and customer cohort analysis.', 'is_private' => true]
        );
        MeetingNote::query()->updateOrCreate(
            ['meeting_id' => $meeting->id, 'user_id' => $investor->id],
            ['body' => 'Clarify expansion assumptions before the next investment committee review.', 'is_private' => false]
        );

        $message = Message::query()->firstOrCreate(
            [
                'conversation_id' => $conversation->id,
                'sender_user_id' => $owner->id,
                'body' => 'The requested financial summary is attached for review.',
            ],
            ['type' => 'file']
        );

        $path = 'demo/messages/'.$message->id.'/financial-summary.pdf';
        $this->putDemoPdf($path, 'Conversation financial summary');
        MessageAttachment::query()->updateOrCreate(
            ['message_id' => $message->id, 'original_name' => 'financial-summary.pdf'],
            [
                'disk' => 'local',
                'path' => $path,
                'mime_type' => 'application/pdf',
                'size_bytes' => Storage::disk('local')->size($path),
                'sha256' => hash('sha256', Storage::disk('local')->get($path)),
            ]
        );
    }

    private function seedSupportData(User $owner, User $investor, User $supportAgent, User $admin): void
    {
        $tickets = [
            [
                'reference' => 'SUP-DEMO-001',
                'requester' => $owner,
                'category' => 'startup',
                'priority' => 'high',
                'status' => 'in_progress',
                'subject' => 'Need help preparing project documents',
                'assigned' => $supportAgent,
            ],
            [
                'reference' => 'SUP-DEMO-002',
                'requester' => $investor,
                'category' => 'investment',
                'priority' => 'normal',
                'status' => 'resolved',
                'subject' => 'Question about match score details',
                'assigned' => $supportAgent,
            ],
        ];

        foreach ($tickets as $ticketData) {
            $ticket = SupportTicket::query()->updateOrCreate(
                ['reference' => $ticketData['reference']],
                [
                    'requester_user_id' => $ticketData['requester']->id,
                    'assigned_to_user_id' => $ticketData['assigned']->id,
                    'category' => $ticketData['category'],
                    'priority' => $ticketData['priority'],
                    'status' => $ticketData['status'],
                    'subject' => $ticketData['subject'],
                    'last_message_at' => now(),
                    'resolved_at' => $ticketData['status'] === 'resolved' ? now()->subHour() : null,
                    'closed_at' => null,
                ]
            );

            SupportMessage::query()->firstOrCreate(
                [
                    'support_ticket_id' => $ticket->id,
                    'sender_user_id' => $ticketData['requester']->id,
                    'body' => 'This is a realistic demonstration support request.',
                ],
                ['is_internal' => false, 'metadata' => ['source' => 'full-fake-data']]
            );
            SupportMessage::query()->firstOrCreate(
                [
                    'support_ticket_id' => $ticket->id,
                    'sender_user_id' => $supportAgent->id,
                    'body' => 'The support team has reviewed the request and provided the next steps.',
                ],
                ['is_internal' => false, 'metadata' => ['response_time_minutes' => 18]]
            );
            SupportMessage::query()->firstOrCreate(
                [
                    'support_ticket_id' => $ticket->id,
                    'sender_user_id' => $admin->id,
                    'body' => 'Internal quality-control note for the support team.',
                ],
                ['is_internal' => true, 'metadata' => ['visibility' => 'staff_only']]
            );
        }
    }

    private function seedNotificationsAndAuditLogs(
        User $admin,
        User $reviewer,
        User $owner,
        User $investor,
        User $supportAgent,
        User $analyst,
        StartupProject $project,
        Deal $deal
    ): void {
        foreach ([
            [$owner, 'project.published', ['title' => 'Project published', 'startup_project_id' => $project->id]],
            [$investor, 'match.updated', ['title' => 'New high-quality match', 'startup_project_id' => $project->id]],
            [$supportAgent, 'support.assigned', ['title' => 'Support ticket assigned']],
            [$admin, 'deal.updated', ['title' => 'Deal entered due diligence', 'deal_id' => $deal->id]],
        ] as [$user, $type, $data]) {
            DB::table('notifications')->updateOrInsert(
                ['id' => $this->deterministicUuid($type.'-'.$user->id)],
                [
                    'type' => $type,
                    'notifiable_type' => User::class,
                    'notifiable_id' => $user->id,
                    'data' => json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                    'read_at' => $type === 'project.published' ? now()->subHour() : null,
                    'created_at' => now()->subHours(2),
                    'updated_at' => now()->subHours(2),
                ]
            );
        }

        $logs = [
            [$admin, 'admin.team_member_created', User::class, $supportAgent->id],
            [$reviewer, 'verification.approved', User::class, $owner->id],
            [$owner, 'startup.project_published', StartupProject::class, $project->id],
            [$investor, 'deal.document_viewed', Deal::class, $deal->id],
            [$analyst, 'matching.settings_reviewed', MatchSetting::class, 1],
        ];

        foreach ($logs as $index => [$actor, $action, $type, $id]) {
            AuditLog::query()->updateOrCreate(
                ['action' => $action, 'auditable_type' => $type, 'auditable_id' => $id],
                [
                    'actor_user_id' => $actor->id,
                    'old_values' => ['state' => 'before'],
                    'new_values' => ['state' => 'after', 'source' => 'full-fake-data'],
                    'ip_address' => '127.0.0.1',
                    'user_agent' => 'SIMPA Full Fake Data Seeder',
                    'created_at' => now()->subMinutes(30 + $index),
                ]
            );
        }
    }

    private function putDemoPdf(string $path, string $title): void
    {
        $content = "%PDF-1.4\n% SIMPA synthetic document\n1 0 obj\n<< /Type /Catalog >>\nendobj\n% {$title}\n%%EOF\n";
        Storage::disk('local')->put($path, $content);
    }

    private function deterministicUuid(string $seed): string
    {
        $hex = md5($seed);
        return sprintf(
            '%s-%s-4%s-%s%s-%s',
            substr($hex, 0, 8),
            substr($hex, 8, 4),
            substr($hex, 13, 3),
            dechex((hexdec($hex[16]) & 0x3) | 0x8),
            substr($hex, 17, 3),
            substr($hex, 20, 12)
        );
    }

    private function assertDomainCoverage(): void
    {
        $rows = [];
        $emptyTables = [];

        foreach (self::DOMAIN_TABLES as $table) {
            if (! Schema::hasTable($table)) {
                $rows[] = [$table, 'missing'];
                $emptyTables[] = $table.' (missing)';
                continue;
            }

            $count = DB::table($table)->count();
            $rows[] = [$table, (string) $count];
            if ($count === 0) {
                $emptyTables[] = $table;
            }
        }

        $this->command?->newLine();
        $this->command?->info('SIMPA business-table coverage report');
        $this->command?->table(['Table', 'Rows'], $rows);

        if ($emptyTables !== []) {
            throw new \RuntimeException('The following domain tables are still empty: '.implode(', ', $emptyTables));
        }

        $this->command?->info('All SIMPA domain tables contain demonstration data.');
    }

    private function printAccounts(): void
    {
        $this->command?->newLine();
        $this->command?->table(
            ['Role', 'Email', 'Password'],
            [
                ['Super Admin', 'admin@simpa.test', self::PASSWORD],
                ['Reviewer', 'reviewer@simpa.test', self::PASSWORD],
                ['Support Agent', 'support@simpa.test', self::PASSWORD],
                ['Platform Analyst', 'analyst@simpa.test', self::PASSWORD],
                ['Startup Owner', 'owner@simpa.test', self::PASSWORD],
                ['Investor', 'investor@simpa.test', self::PASSWORD],
            ]
        );
    }
}
