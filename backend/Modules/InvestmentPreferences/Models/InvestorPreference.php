<?php

declare(strict_types=1);

namespace Modules\InvestmentPreferences\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Categories\Models\StartupCategory;
use Modules\InvestmentPreferences\Enums\ExitStrategy;
use Modules\InvestmentPreferences\Enums\InvestmentFrequency;
use Modules\InvestmentPreferences\Enums\RiskLevel;

final class InvestorPreference extends Model
{
    protected $fillable = [
        'user_id','available_amount','currency','min_investment_per_project','max_investment_per_project',
        'target_projects_count','remaining_amount','investment_frequency','can_co_invest','can_lead_round',
        'needs_co_investors','accepts_remote_projects','accepts_international_projects','preferred_team_size_min',
        'preferred_team_size_max','min_completion_percentage','min_annual_revenue','min_customers','min_growth_rate',
        'requires_mvp','requires_sales','requires_registered_company','target_ownership_percentage',
        'min_ownership_percentage','max_ownership_percentage','ownership_negotiable','min_valuation','max_valuation',
        'risk_level','expected_payback_months','expected_holding_years','expected_return_percentage','exit_strategy',
        'cares_about_impact','board_seat_required','voting_rights_required','decision_participation_required',
        'offers_mentorship','offers_network_access','offers_technical_support','offers_marketing_support',
        'offers_legal_support','exclude_without_mvp','exclude_without_sales','exclude_above_budget',
        'exclude_below_ownership','exclude_non_negotiable','exclude_unregistered_company','excluded_risk_levels',
        'completion_percentage',
    ];

    protected $casts = [
        'available_amount' => 'decimal:2','min_investment_per_project' => 'decimal:2',
        'max_investment_per_project' => 'decimal:2','remaining_amount' => 'decimal:2',
        'min_annual_revenue' => 'decimal:2','min_growth_rate' => 'decimal:2',
        'target_ownership_percentage' => 'decimal:2','min_ownership_percentage' => 'decimal:2',
        'max_ownership_percentage' => 'decimal:2','min_valuation' => 'decimal:2','max_valuation' => 'decimal:2',
        'expected_return_percentage' => 'decimal:2','investment_frequency' => InvestmentFrequency::class,
        'risk_level' => RiskLevel::class,'exit_strategy' => ExitStrategy::class,'excluded_risk_levels' => 'array',
        'can_co_invest' => 'boolean','can_lead_round' => 'boolean','needs_co_investors' => 'boolean',
        'accepts_remote_projects' => 'boolean','accepts_international_projects' => 'boolean',
        'requires_mvp' => 'boolean','requires_sales' => 'boolean','requires_registered_company' => 'boolean',
        'ownership_negotiable' => 'boolean','cares_about_impact' => 'boolean','board_seat_required' => 'boolean',
        'voting_rights_required' => 'boolean','decision_participation_required' => 'boolean',
        'offers_mentorship' => 'boolean','offers_network_access' => 'boolean','offers_technical_support' => 'boolean',
        'offers_marketing_support' => 'boolean','offers_legal_support' => 'boolean','exclude_without_mvp' => 'boolean',
        'exclude_without_sales' => 'boolean','exclude_above_budget' => 'boolean','exclude_below_ownership' => 'boolean',
        'exclude_non_negotiable' => 'boolean','exclude_unregistered_company' => 'boolean','completion_percentage' => 'integer',
    ];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }

    public function preferredCategories(): BelongsToMany
    {
        return $this->belongsToMany(StartupCategory::class, 'investor_preferred_categories', 'investor_preference_id', 'startup_category_id')
            ->withPivot('priority')->withTimestamps()->orderByPivot('priority');
    }

    public function excludedCategories(): BelongsToMany
    {
        return $this->belongsToMany(StartupCategory::class, 'investor_excluded_categories', 'investor_preference_id', 'startup_category_id')
            ->withTimestamps();
    }

    public function preferredLocations(): HasMany { return $this->hasMany(InvestorPreferredLocation::class)->orderBy('priority'); }
    public function excludedLocations(): HasMany { return $this->hasMany(InvestorExcludedLocation::class); }
    public function preferredStages(): HasMany { return $this->hasMany(InvestorPreferredStage::class)->orderBy('priority'); }
    public function preferredFundingTypes(): HasMany { return $this->hasMany(InvestorPreferredFundingType::class)->orderBy('priority'); }
}
