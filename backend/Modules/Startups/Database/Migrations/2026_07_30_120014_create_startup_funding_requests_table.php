<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('startup_funding_requests', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('startup_project_id');
            $table->decimal('amount_requested', 18, 2);
            $table->char('currency', 3);
            $table->decimal('minimum_investment', 18, 2)->nullable();
            $table->decimal('maximum_investment', 18, 2)->nullable();
            $table->string('round_type', 40);
            $table->decimal('equity_offered_percentage', 5, 2)->nullable();
            $table->boolean('equity_negotiable')->default(false);
            $table->decimal('minimum_equity_percentage', 5, 2)->nullable();
            $table->decimal('maximum_equity_percentage', 5, 2)->nullable();
            $table->decimal('pre_money_valuation', 18, 2)->nullable();
            $table->decimal('post_money_valuation', 18, 2)->nullable();
            $table->boolean('has_existing_investors')->default(false);
            $table->decimal('previously_raised_amount', 18, 2)->default(0);
            $table->decimal('distributed_equity_percentage', 5, 2)->default(0);
            $table->date('fundraising_deadline')->nullable();
            $table->boolean('accepts_multiple_investors')->default(false);
            $table->unsignedSmallInteger('maximum_investors')->nullable();
            $table->boolean('strategic_investor_required')->default(false);
            $table->boolean('accepts_foreign_investors')->default(true);
            $table->text('support_needed')->nullable();
            $table->timestamps();

            $table->unique('startup_project_id', 'uq_startup_funding_project');
            $table->foreign('startup_project_id', 'fk_startup_funding_project')
                ->references('id')->on('startup_projects')->cascadeOnDelete();
            $table->index(['currency', 'amount_requested'], 'idx_startup_funding_currency_amount');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('startup_funding_requests');
    }
};
