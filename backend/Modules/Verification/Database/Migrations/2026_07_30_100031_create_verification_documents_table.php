<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('verification_documents', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('verification_id');
            $table->foreignId('user_id');
            $table->string('document_type', 60);
            $table->string('original_name', 255);
            $table->string('stored_name', 255);
            $table->string('disk', 32)->default('local');
            $table->string('path', 1000);
            $table->string('mime_type', 120);
            $table->unsignedBigInteger('size_bytes');
            $table->char('checksum_sha256', 64);
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['verification_id', 'document_type'], 'ver_docs_ver_type_idx');
            $table->index(['user_id', 'created_at'], 'ver_docs_user_date_idx');
            $table->foreign('verification_id', 'ver_docs_verification_fk')
                ->references('id')->on('identity_verifications')->cascadeOnDelete();
            $table->foreign('user_id', 'ver_docs_user_fk')
                ->references('id')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('verification_documents');
    }
};
