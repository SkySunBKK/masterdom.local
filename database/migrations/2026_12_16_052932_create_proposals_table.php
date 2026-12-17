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
        Schema::create('proposals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('applications')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('executor_id')->constrained('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->decimal('total_cost', 12, 2);
            $table->string('estimated_duration');
            $table->text('work_description');
            $table->text('comment')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->string('status');
            $table->timestamp('updated_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proposals');
    }
};
