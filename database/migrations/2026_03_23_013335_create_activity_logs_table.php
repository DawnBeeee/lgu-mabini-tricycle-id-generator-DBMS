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
    Schema::create('activity_logs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('action');         // e.g. 'created', 'updated', 'deleted', 'status_changed', 'printed'
        $table->string('description');    // e.g. 'Created driver Juan dela Cruz'
        $table->string('subject_type')->nullable(); // e.g. 'Driver'
        $table->unsignedBigInteger('subject_id')->nullable();
        $table->string('ip_address')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('activity_logs');
}
};
