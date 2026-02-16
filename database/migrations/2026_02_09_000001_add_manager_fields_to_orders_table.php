<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('master_id')
                ->nullable()
                ->constrained('workers')
                ->nullOnDelete();

            $table->string('rejection_reason', 50)->nullable();
            $table->text('rejection_comment')->nullable();
            $table->text('reschedule_reason')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['master_id']);
            $table->dropColumn(['master_id', 'rejection_reason', 'rejection_comment', 'reschedule_reason']);
        });
    }
};

