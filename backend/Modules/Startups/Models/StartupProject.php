<?php

declare(strict_types=1);

namespace Modules\Startups\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Categories\Models\StartupCategory;
use Modules\Locations\Models\City;
use Modules\Locations\Models\Country;
use Modules\Locations\Models\Governorate;
use Modules\StartupDocuments\Models\StartupDocument;
use Modules\StartupTeams\Models\StartupTeamInvitation;
use Modules\StartupTeams\Models\StartupTeamMember;
use Modules\Startups\Database\Factories\StartupProjectFactory;
use Modules\Startups\Enums\CustomerType;
use Modules\Startups\Enums\LegalRegistrationStatus;
use Modules\Startups\Enums\OperatingScope;
use Modules\Startups\Enums\ProjectType;
use Modules\Startups\Enums\StartupStage;
use Modules\Startups\Enums\StartupStatus;

final class StartupProject extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'owner_user_id','primary_category_id','country_id','governorate_id','city_id','name_ar','name_en','slug','tagline','short_description','detailed_description','logo_path','cover_path','started_at','project_type','legal_registration_status','legal_company_name','commercial_registration_number','website_url','pitch_video_url','pitch_video_duration_seconds','presentation_language','problem_statement','problem_audience','problem_size','solution_description','solution_workflow','value_proposition','competitive_advantage','defensibility','current_alternatives','impact_summary','customer_type','target_audience','target_market_summary','international_expansion','tam','sam','som','go_to_market_strategy','customer_acquisition_channels','stage','completion_percentage','completed_work','remaining_work','expected_launch_date','registered_users','monthly_active_users','paying_customers','growth_rate','retention_rate','churn_rate','downloads_count','transactions_count','revenue_model','revenue_sources','pricing_summary','monthly_revenue','annual_revenue','monthly_expenses','burn_rate','runway_months','financials_private','operating_scope','physical_headquarters_required','remote_work_supported','headquarters_location','expansion_regions','status','profile_completion_score','workflow_version','is_featured','submitted_at','reviewed_by','reviewed_at','review_notes','changes_requested','published_at','funded_at',
    ];
    protected static function newFactory(): StartupProjectFactory { return StartupProjectFactory::new(); }
    protected $casts = [
        'project_type'=>ProjectType::class,'legal_registration_status'=>LegalRegistrationStatus::class,'customer_type'=>CustomerType::class,'stage'=>StartupStage::class,'operating_scope'=>OperatingScope::class,'status'=>StartupStatus::class,
        'started_at'=>'date','expected_launch_date'=>'date','international_expansion'=>'boolean','financials_private'=>'boolean','physical_headquarters_required'=>'boolean','remote_work_supported'=>'boolean','is_featured'=>'boolean','submitted_at'=>'datetime','reviewed_at'=>'datetime','published_at'=>'datetime','funded_at'=>'datetime',
        'tam'=>'decimal:2','sam'=>'decimal:2','som'=>'decimal:2','monthly_revenue'=>'decimal:2','annual_revenue'=>'decimal:2','monthly_expenses'=>'decimal:2','burn_rate'=>'decimal:2','growth_rate'=>'decimal:2','retention_rate'=>'decimal:2','churn_rate'=>'decimal:2',
    ];
    public function owner(): BelongsTo { return $this->belongsTo(User::class, 'owner_user_id'); }
    public function reviewer(): BelongsTo { return $this->belongsTo(User::class, 'reviewed_by'); }
    public function primaryCategory(): BelongsTo { return $this->belongsTo(StartupCategory::class, 'primary_category_id'); }
    public function categories(): BelongsToMany { return $this->belongsToMany(StartupCategory::class,'startup_project_categories','startup_project_id','startup_category_id')->withTimestamps(); }
    public function tags(): BelongsToMany { return $this->belongsToMany(StartupTag::class,'startup_project_tags','startup_project_id','startup_tag_id')->withTimestamps(); }
    public function country(): BelongsTo { return $this->belongsTo(Country::class); }
    public function governorate(): BelongsTo { return $this->belongsTo(Governorate::class); }
    public function city(): BelongsTo { return $this->belongsTo(City::class); }
    public function milestones(): HasMany { return $this->hasMany(StartupMilestone::class)->orderBy('sort_order'); }
    public function fundingRequest(): HasOne { return $this->hasOne(StartupFundingRequest::class); }
    public function documents(): HasMany { return $this->hasMany(StartupDocument::class); }
    public function links(): HasMany { return $this->hasMany(StartupProjectLink::class)->orderBy('sort_order')->orderBy('id'); }
    public function statusHistories(): HasMany { return $this->hasMany(StartupStatusHistory::class)->latest('created_at'); }
    public function teamMembers(): HasMany { return $this->hasMany(StartupTeamMember::class)->orderBy('id'); }
    public function teamInvitations(): HasMany { return $this->hasMany(StartupTeamInvitation::class); }
    public function metrics(): HasMany { return $this->hasMany(StartupMetric::class)->latest('recorded_at'); }
    public function financials(): HasMany { return $this->hasMany(StartupFinancial::class)->latest('period_end'); }
    public function competitors(): HasMany { return $this->hasMany(StartupCompetitor::class)->orderBy('sort_order'); }
    public function markets(): HasMany { return $this->hasMany(StartupMarket::class)->orderBy('priority'); }
    public function partnerships(): HasMany { return $this->hasMany(StartupPartnership::class)->latest('started_at'); }
    public function ownerships(): HasMany { return $this->hasMany(StartupOwnership::class)->orderByDesc('ownership_percentage'); }
}
