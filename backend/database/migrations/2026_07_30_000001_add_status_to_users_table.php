<?php

declare(strict_types=1);

use App\Enums\AccountStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('status', 32)
                ->default(AccountStatus::PENDING->value)
                ->after('password');

            $table->index('status', 'users_status_idx');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropIndex('users_status_idx');
            $table->dropColumn('status');
        });
    }
};
