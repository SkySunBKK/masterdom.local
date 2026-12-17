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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('executor_id')->constrained('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('service_type_id')->constrained('service_types')->cascadeOnDelete()->cascadeOnUpdate();
            $table->text('description');
            $table->decimal('min_price', 12, 2);
            $table->string('unit');
            $table->string('image_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->string('moderation_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
