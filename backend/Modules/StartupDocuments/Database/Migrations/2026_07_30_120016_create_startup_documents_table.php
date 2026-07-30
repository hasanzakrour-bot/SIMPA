<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('startup_documents', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('startup_project_id');
            $table->foreignId('uploader_user_id');
            $table->string('type', 50);
            $table->string('name', 190);
            $table->string('original_name', 255);
            $table->string('description', 500)->nullable();
            $table->string('disk', 40)->default('local');
            $table->string('path');
            $table->string('mime_type', 120);
            $table->unsignedBigInteger('size_bytes');
            $table->string('privacy_level', 40)->default('private');
            $table->boolean('requires_nda')->default(false);
            $table->boolean('is_downloadable')->default(true);
            $table->unsignedSmallInteger('version')->default(1);
            $table->char('checksum_sha256', 64);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('startup_project_id', 'fk_startup_documents_project')
                ->references('id')->on('startup_projects')->cascadeOnDelete();
            $table->foreign('uploader_user_id', 'fk_startup_documents_uploader')
                ->references('id')->on('users')->restrictOnDelete();
            $table->index(['startup_project_id', 'privacy_level'], 'idx_startup_docs_project_privacy');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('startup_documents');
    }
};
