<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('startup_funding_allocations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('startup_funding_request_id');
            $table->string('category', 60);
            $table->string('custom_label', 160)->nullable();
            $table->decimal('percentage', 5, 2);
            $table->decimal('amount', 18, 2);
            $table->timestamps();

            $table->foreign('startup_funding_request_id', 'fk_funding_alloc_request')
                ->references('id')->on('startup_funding_requests')->cascadeOnDelete();
            $table->unique(['startup_funding_request_id', 'category'], 'uq_funding_alloc_request_cat');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('startup_funding_allocations');
    }
};
