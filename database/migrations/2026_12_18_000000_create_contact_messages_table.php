<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('contact_messages')) {
            Schema::create('contact_messages', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('sender_name');
                $table->string('sender_email');
                $table->string('subject');
                $table->text('message');
                $table->string('status')->default('Новое');
                $table->timestamp('created_at')->useCurrent();
            });
        }

        if (Schema::hasTable('proposals')) {
            try {
                \Illuminate\Support\Facades\DB::statement("CREATE UNIQUE INDEX IF NOT EXISTS proposals_one_accepted_per_application ON proposals(application_id) WHERE status = 'Принято'");
            } catch (\Throwable $e) {
                // Старые данные не изменяются; выбор единственного исполнителя также проверяется в транзакции.
            }

            try {
                \Illuminate\Support\Facades\DB::statement("CREATE UNIQUE INDEX IF NOT EXISTS proposals_one_active_executor_offer ON proposals(application_id, executor_id) WHERE status IN ('Ожидает рассмотрения', 'Принято')");
            } catch (\Throwable $e) {
                // Старые данные не изменяются; активное предложение проверяется в контроллере.
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
        \Illuminate\Support\Facades\DB::statement('DROP INDEX IF EXISTS proposals_one_accepted_per_application');
        \Illuminate\Support\Facades\DB::statement('DROP INDEX IF EXISTS proposals_one_active_executor_offer');
    }
};
