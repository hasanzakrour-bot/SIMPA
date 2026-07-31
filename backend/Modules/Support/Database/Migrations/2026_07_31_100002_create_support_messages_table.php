<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('support_messages', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('support_ticket_id')->constrained('support_tickets', 'id', 'sm_ticket_fk')->cascadeOnDelete();
            $table->foreignId('sender_user_id')->constrained('users', 'id', 'sm_sender_fk')->cascadeOnDelete();
            $table->longText('body');
            $table->boolean('is_internal')->default(false);
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->index(['support_ticket_id', 'created_at'], 'sm_ticket_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('support_messages');
    }
};
