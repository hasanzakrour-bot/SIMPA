<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('startup_financials', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('startup_project_id');
            $table->string('period_type', 24);
            $table->date('period_start');
            $table->date('period_end');
            $table->char('currency', 3);
            $table->decimal('revenue', 20, 2)->default(0);
            $table->decimal('cost_of_goods_sold', 20, 2)->default(0);
            $table->decimal('gross_profit', 20, 2)->default(0);
            $table->decimal('operating_expenses', 20, 2)->default(0);
            $table->decimal('net_profit_loss', 20, 2)->default(0);
            $table->decimal('cash_balance', 20, 2)->nullable();
            $table->decimal('burn_rate', 20, 2)->nullable();
            $table->unsignedSmallInteger('runway_months')->nullable();
            $table->decimal('cac', 20, 2)->nullable();
            $table->decimal('ltv', 20, 2)->nullable();
            $table->decimal('gross_margin', 8, 2)->nullable();
            $table->string('visibility', 32)->default('private');
            $table->string('source', 120)->nullable();
            $table->boolean('is_audited')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('startup_project_id', 'fk_st_fin_project')
                ->references('id')->on('startup_projects')->cascadeOnDelete();
            $table->unique(['startup_project_id', 'period_type', 'period_start', 'period_end'], 'uq_st_fin_project_period');
            $table->index(['startup_project_id', 'visibility'], 'idx_st_fin_project_visibility');
        });
    }
    public function down(): void { Schema::dropIfExists('startup_financials'); }
};
