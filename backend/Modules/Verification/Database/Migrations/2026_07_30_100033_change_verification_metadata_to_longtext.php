<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('identity_verifications') || ! Schema::hasColumn('identity_verifications', 'metadata')) {
            return;
        }

        $driver = DB::connection()->getDriverName();

        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE identity_verifications MODIFY metadata LONGTEXT NULL');
            return;
        }

        if ($driver === 'pgsql') {
            DB::statement('ALTER TABLE identity_verifications ALTER COLUMN metadata TYPE TEXT');
        }

        // SQLite stores values dynamically; no physical column alteration is required.
    }

    public function down(): void
    {
        if (! Schema::hasTable('identity_verifications') || ! Schema::hasColumn('identity_verifications', 'metadata')) {
            return;
        }

        $driver = DB::connection()->getDriverName();

        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE identity_verifications MODIFY metadata JSON NULL');
            return;
        }

        if ($driver === 'pgsql') {
            DB::statement('ALTER TABLE identity_verifications ALTER COLUMN metadata TYPE JSON USING metadata::json');
        }
    }
};
