<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('identity_verifications', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id');
            $table->string('type', 40);
            $table->string('status', 40)->default('not_submitted');
            $table->foreignId('reviewer_id')->nullable();
            $table->text('requested_changes')->nullable();
            $table->text('rejection_reason')->nullable();

            // Encrypted casts produce ciphertext with non-deterministic length.
            // A JSON column is not suitable for encrypted:array values.
            $table->longText('metadata')->nullable();

            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'type'], 'identity_ver_user_type_uq');
            $table->index(['status', 'submitted_at'], 'identity_ver_status_date_idx');
            $table->foreign('user_id', 'identity_ver_user_fk')
                ->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('reviewer_id', 'identity_ver_reviewer_fk')
                ->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('identity_verifications');
    }
};
