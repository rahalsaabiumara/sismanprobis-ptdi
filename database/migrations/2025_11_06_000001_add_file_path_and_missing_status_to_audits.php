<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $connection = config('database.default');
        $driver = config("database.connections.$connection.driver");

        // Only run constraint modification if PostgreSQL
        if ($driver === 'pgsql') {
            // Drop old check constraint
            DB::statement("ALTER TABLE audits DROP CONSTRAINT IF EXISTS audits_status_check");

            // Recreate with 'missing'
            DB::statement("
                ALTER TABLE audits 
                ADD CONSTRAINT audits_status_check CHECK (
                    status IN ('scheduled', 'in-progress', 'completed', 'missing')
                )
            ");
        }

        // Both PostgreSQL & SQLite support adding columns normally
        Schema::table('audits', function (Blueprint $table) {
            if (!Schema::hasColumn('audits', 'file_path')) {
                $table->string('file_path')->nullable()->after('findings');
            }
        });
    }

    public function down(): void
    {
        $connection = config('database.default');
        $driver = config("database.connections.$connection.driver");

        // Only drop/restore constraint for PostgreSQL
        if ($driver === 'pgsql') {
            DB::statement("ALTER TABLE audits DROP CONSTRAINT IF EXISTS audits_status_check");

            DB::statement("
                ALTER TABLE audits 
                ADD CONSTRAINT audits_status_check CHECK (
                    status IN ('scheduled', 'in-progress', 'completed')
                )
            ");
        }

        Schema::table('audits', function (Blueprint $table) {
            if (Schema::hasColumn('audits', 'file_path')) {
                $table->dropColumn('file_path');
            }
        });
    }
};
