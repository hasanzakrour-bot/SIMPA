<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('startup_partnerships', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('startup_project_id');
            $table->string('partner_name', 180);
            $table->string('partner_type', 120)->nullable();
            $table->string('status', 24);
            $table->string('website_url')->nullable();
            $table->date('started_at')->nullable();
            $table->date('ended_at')->nullable();
            $table->text('summary')->nullable();
            $table->text('value_provided')->nullable();
            $table->text('strategic_value')->nullable();
            $table->boolean('is_public')->default(false);
            $table->timestamps();

            $table->foreign('startup_project_id', 'fk_st_partners_project')
                ->references('id')->on('startup_projects')->cascadeOnDelete();
            $table->index(['startup_project_id', 'status'], 'idx_st_partners_project_status');
        });
    }
    public function down(): void { Schema::dropIfExists('startup_partnerships'); }
};
