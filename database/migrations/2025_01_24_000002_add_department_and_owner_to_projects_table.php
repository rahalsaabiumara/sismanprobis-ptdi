<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            // Hapus progress hanya jika ada kolomnya
            if (Schema::hasColumn('projects', 'progress')) {
                $table->dropColumn('progress');
            }

            // Tambahkan department jika belum ada
            if (!Schema::hasColumn('projects', 'department')) {
                $table->enum('department', ['GR400', 'GR3000', 'IT'])
                    ->nullable()
                    ->after('status');
            }

            // Tambahkan owner_id jika belum ada
            if (!Schema::hasColumn('projects', 'owner_id')) {
                $table->foreignId('owner_id')
                    ->nullable()
                    ->after('department')
                    ->constrained('users')
                    ->nullOnDelete();
            }
        });

        // Perbarui data existing (untuk jaga-jaga jika migrasi dilakukan di DB yang sudah terisi)
        $projects = DB::table('projects')->get();
        foreach ($projects as $project) {
            DB::table('projects')
                ->where('id', $project->id)
                ->update([
                    'department' => $project->department ?? 'IT',
                    'owner_id' => $project->owner_id ?? $project->created_by,
                ]);
        }

        // ⚠️ Jangan ubah kolom jadi NOT NULL langsung.
        // Ini bikin gagal kalau seeder belum isi kolom tsb.
        // Kalau kamu mau menegaskan NOT NULL, buat migrasi baru khusus validasi setelah data lengkap.
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (Schema::hasColumn('projects', 'owner_id')) {
                $table->dropForeign(['owner_id']);
            }

            $table->dropColumn(['department', 'owner_id']);

            // Restore progress field
            if (!Schema::hasColumn('projects', 'progress')) {
                $table->integer('progress')->default(0);
            }
        });
    }
};
