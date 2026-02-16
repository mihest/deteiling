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
        Schema::create('training_workers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('worker_id')->constrained();
            $table->string('name_course', 50);
            $table->date('date_training');
            $table->string('name_institution', 255);
            $table->string('document_type', 50);
            $table->string('document_number', 20);
            $table->date('date_delivery_document');
            $table->string('document_scan', 50)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('training_workers');
    }
};
