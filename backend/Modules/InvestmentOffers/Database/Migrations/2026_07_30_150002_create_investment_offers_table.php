<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('investment_offers', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('investment_interest_id')->nullable()->constrained('investment_interests', indexName: 'io_interest_fk')->nullOnDelete();
            $table->foreignId('startup_project_id')->constrained('startup_projects', indexName: 'io_project_fk')->cascadeOnDelete();
            $table->foreignId('investor_user_id')->constrained('users', indexName: 'io_investor_fk')->cascadeOnDelete();
            $table->unsignedInteger('current_version_number')->default(1);
            $table->string('status', 32)->default('submitted');
            $table->char('currency', 3);
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['startup_project_id','status'], 'io_project_status_idx');
            $table->index(['investor_user_id','status'], 'io_investor_status_idx');
        });
    }
    public function down(): void { Schema::dropIfExists('investment_offers'); }
};
