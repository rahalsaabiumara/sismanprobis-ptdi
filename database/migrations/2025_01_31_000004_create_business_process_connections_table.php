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
        Schema::create('business_process_connections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('from_process_id')->constrained('business_processes')->onDelete('cascade');
            $table->foreignId('to_process_id')->constrained('business_processes')->onDelete('cascade');
            $table->string('label')->nullable(); // Connection label (e.g., "Yes", "No")
            $table->string('line_type')->default('solid'); // solid, dashed
            $table->timestamps();
            
            // Indexes
            $table->index('from_process_id');
            $table->index('to_process_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_process_connections');
    }
};
