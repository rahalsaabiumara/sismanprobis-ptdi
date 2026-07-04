<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            // Tambahkan kolom 'category' dulu agar tidak error saat migrasi berikutnya
            if (!Schema::hasColumn('documents', 'category')) {
                $table->string('category')->nullable()->after('status');
            }

            if (!Schema::hasColumn('documents', 'section')) {
                $table->string('section')->nullable()->after('category');
            }

            if (!Schema::hasColumn('documents', 'document_number')) {
                $table->string('document_number')->nullable()->after('section');
            }

            if (!Schema::hasColumn('documents', 'version')) {
                $table->string('version')->default('1.0')->after('document_number');
            }

            if (!Schema::hasColumn('documents', 'file_path')) {
                $table->string('file_path')->nullable()->after('version');
            }

            if (!Schema::hasColumn('documents', 'created_by')) {
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            }

            if (!Schema::hasColumn('documents', 'updated_by')) {
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            }

            if (!Schema::hasColumn('documents', 'effective_date')) {
                $table->date('effective_date')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            if (Schema::hasColumn('documents', 'created_by')) {
                $table->dropForeign(['created_by']);
            }

            if (Schema::hasColumn('documents', 'updated_by')) {
                $table->dropForeign(['updated_by']);
            }

            $table->dropColumn([
                'category',
                'section',
                'document_number',
                'version',
                'file_path',
                'created_by',
                'updated_by',
                'effective_date'
            ]);
        });
    }
};
