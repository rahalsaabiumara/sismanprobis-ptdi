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
        Schema::create('business_processes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('department')->nullable(); // DOA, SK, Umum
            $table->integer('level')->default(0); // 0-5 levels
            $table->foreignId('parent_id')->nullable()->constrained('business_processes')->onDelete('cascade');
            $table->integer('position_x')->default(0); // X position in flowchart
            $table->integer('position_y')->default(0); // Y position in flowchart
            $table->integer('order')->default(0); // Display order
            $table->string('shape')->default('rectangle'); // rectangle, diamond, circle, etc.
            $table->string('color')->default('#3B82F6'); // Node color
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('updated_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            
            // Indexes
            $table->index(['level', 'parent_id']);
            $table->index('department');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_processes');
    }
};
