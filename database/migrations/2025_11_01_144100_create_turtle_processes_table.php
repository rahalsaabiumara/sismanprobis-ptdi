<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('turtle_processes', function (Blueprint $table) {
            $table->id();
            $table->string('process_name');
            $table->string('process_owner')->nullable();
            $table->text('critical_success_factors')->nullable();
            $table->text('start_event')->nullable();
            $table->text('end_event')->nullable();
            $table->text('supplier')->nullable();
            $table->text('input')->nullable();
            $table->text('interfaces_input')->nullable();
            $table->text('resources')->nullable();
            $table->text('personnel')->nullable();
            $table->text('process_steps')->nullable();
            $table->text('output')->nullable();
            $table->text('interfaces_output')->nullable();
            $table->text('process_indicators')->nullable();
            $table->text('objectives')->nullable();
            $table->text('customers')->nullable();
            $table->text('risk_analysis')->nullable();
            $table->text('reference_documents')->nullable();
            $table->text('process_improvement')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('turtle_processes');
    }
};
