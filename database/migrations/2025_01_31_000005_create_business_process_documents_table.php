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
        Schema::create('business_process_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_process_id')->constrained()->onDelete('cascade');
            $table->string('process_name'); // From turtle diagram
            $table->string('process_owner')->nullable();
            $table->text('objectives')->nullable(); // Multi-line objectives
            
            // Inputs
            $table->json('inputs')->nullable(); // Array of input items
            
            // Process Details
            $table->text('process_description')->nullable();
            $table->json('activities')->nullable(); // Array of activities
            $table->json('resources')->nullable(); // Array of resources
            
            // Outputs
            $table->json('outputs')->nullable(); // Array of output items
            
            // Monitoring & Measurement
            $table->json('kpis')->nullable(); // Key Performance Indicators
            $table->json('monitoring_methods')->nullable();
            
            // References
            $table->json('related_documents')->nullable(); // Array of document IDs or references
            $table->json('referenced_processes')->nullable(); // Array of business process IDs that this process references
            $table->json('regulations')->nullable(); // Related regulations
            
            // Generated PDF path
            $table->string('pdf_path')->nullable();
            
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('updated_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            
            // Index
            $table->index('business_process_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_process_documents');
    }
};
