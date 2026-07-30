<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('negotiation_threads', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('investment_offer_id')->unique('nt_offer_uq')->constrained('investment_offers', indexName: 'nt_offer_fk')->cascadeOnDelete();
            $table->string('status', 32)->default('initiated');
            $table->foreignId('waiting_for_user_id')->nullable()->constrained('users', indexName: 'nt_waiting_user_fk')->nullOnDelete();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('negotiation_threads'); }
};
