<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('deals', function(Blueprint $table): void {
  $table->id();
  $table->foreignId('startup_project_id')->constrained('startup_projects', indexName:'deal_project_fk')->cascadeOnDelete();
  $table->foreignId('investor_user_id')->constrained('users', indexName:'deal_investor_fk')->cascadeOnDelete();
  $table->foreignId('investment_offer_id')->unique('deal_offer_uq')->constrained('investment_offers', indexName:'deal_offer_fk')->cascadeOnDelete();
  $table->string('status',40)->default('new'); $table->decimal('agreed_amount',18,2); $table->decimal('agreed_equity_percentage',5,2); $table->char('currency',3);
  $table->timestamp('opened_at')->nullable(); $table->timestamp('closed_at')->nullable(); $table->timestamp('cancelled_at')->nullable(); $table->timestamps(); $table->softDeletes();
  $table->index(['startup_project_id','status'],'deal_project_status_idx'); $table->index(['investor_user_id','status'],'deal_investor_status_idx');
 }); }
 public function down(): void { Schema::dropIfExists('deals'); }
};
