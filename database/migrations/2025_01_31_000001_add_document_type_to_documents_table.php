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
            // Add document_type to differentiate between Manual, Prosedur, etc.
            $table->string('document_type')->nullable()->after('section');
            
            // Index for better query performance
            $table->index(['category', 'document_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropIndex(['category', 'document_type']);
            $table->dropColumn('document_type');
        });
    }
};
