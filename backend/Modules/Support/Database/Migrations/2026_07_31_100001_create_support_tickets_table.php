<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('support_tickets', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('requester_user_id')->constrained('users', 'id', 'st_requester_fk')->cascadeOnDelete();
            $table->foreignId('assigned_to_user_id')->nullable()->constrained('users', 'id', 'st_assignee_fk')->nullOnDelete();
            $table->string('reference', 32)->unique('st_reference_uq');
            $table->string('category', 40);
            $table->string('priority', 20)->default('normal');
            $table->string('status', 30)->default('open');
            $table->string('subject', 190);
            $table->timestamp('last_message_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();
            $table->index(['requester_user_id', 'status'], 'st_requester_status_idx');
            $table->index(['assigned_to_user_id', 'status'], 'st_assignee_status_idx');
            $table->index(['priority', 'last_message_at'], 'st_priority_activity_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('support_tickets');
    }
};
