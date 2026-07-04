<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->string('organisasi')->nullable()->after('effective_date');
            $table->string('divisi')->nullable()->after('organisasi');
            $table->string('subject')->nullable()->after('divisi');
            $table->string('sub_subject')->nullable()->after('subject');
            $table->text('remark')->nullable()->after('sub_subject');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropColumn([
                'organisasi',
                'divisi',
                'subject',
                'sub_subject',
                'remark'
            ]);
        });
    }
};
