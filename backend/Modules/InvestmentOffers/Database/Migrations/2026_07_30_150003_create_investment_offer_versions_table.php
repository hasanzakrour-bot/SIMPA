<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('investment_offer_versions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('investment_offer_id')->constrained('investment_offers', indexName: 'iov_offer_fk')->cascadeOnDelete();
            $table->foreignId('created_by_user_id')->constrained('users', indexName: 'iov_creator_fk')->cascadeOnDelete();
            $table->unsignedInteger('version_number');
            $table->decimal('amount', 18, 2);
            $table->decimal('equity_percentage', 5, 2);
            $table->decimal('proposed_valuation', 18, 2)->nullable();
            $table->string('investment_type', 48);
            $table->json('payment_schedule')->nullable();
            $table->text('conditions')->nullable();
            $table->json('rights')->nullable();
            $table->boolean('board_seat')->default(false);
            $table->boolean('voting_rights')->default(false);
            $table->text('protection_terms')->nullable();
            $table->string('exit_strategy', 64)->nullable();
            $table->text('notes')->nullable();
            $table->string('attachment_disk', 32)->nullable();
            $table->string('attachment_path')->nullable();
            $table->string('attachment_name')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->unique(['investment_offer_id','version_number'], 'iov_offer_version_uq');
        });
    }
    public function down(): void { Schema::dropIfExists('investment_offer_versions'); }
};
