<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('negotiation_messages', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('negotiation_thread_id')->constrained('negotiation_threads', indexName: 'nm_thread_fk')->cascadeOnDelete();
            $table->foreignId('sender_user_id')->constrained('users', indexName: 'nm_sender_fk')->cascadeOnDelete();
            $table->foreignId('offer_version_id')->nullable()->constrained('investment_offer_versions', indexName: 'nm_version_fk')->nullOnDelete();
            $table->string('type', 32)->default('message');
            $table->text('body')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->index(['negotiation_thread_id','created_at'], 'nm_thread_created_idx');
        });
    }
    public function down(): void { Schema::dropIfExists('negotiation_messages'); }
};
