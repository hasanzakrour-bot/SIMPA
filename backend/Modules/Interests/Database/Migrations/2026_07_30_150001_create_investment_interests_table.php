<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('investment_interests', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('investor_user_id')->constrained('users', indexName: 'ii_investor_fk')->cascadeOnDelete();
            $table->foreignId('startup_project_id')->constrained('startup_projects', indexName: 'ii_project_fk')->cascadeOnDelete();
            $table->foreignId('project_match_id')->nullable()->constrained('project_matches', indexName: 'ii_match_fk')->nullOnDelete();
            $table->string('status', 32)->default('pending');
            $table->text('intro_message')->nullable();
            $table->text('interest_reason')->nullable();
            $table->decimal('proposed_amount', 18, 2)->nullable();
            $table->char('currency', 3)->nullable();
            $table->decimal('proposed_equity_percentage', 5, 2)->nullable();
            $table->json('support_types')->nullable();
            $table->boolean('meeting_requested')->default(false);
            $table->boolean('documents_requested')->default(false);
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('viewed_at')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['startup_project_id','status'], 'ii_project_status_idx');
            $table->index(['investor_user_id','status'], 'ii_investor_status_idx');
        });
    }
    public function down(): void { Schema::dropIfExists('investment_interests'); }
};
