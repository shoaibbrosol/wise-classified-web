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
        Schema::create('manual_notifications', function (Blueprint $table) {
            $table->id();
            $table->string('title', 60);
            $table->string('message', 150);
            $table->string('redirect_url');
            $table->enum('target_platform', ['app', 'web', 'both']);
            $table->enum('priority', ['1st', '2nd', '3rd'])->nullable();
            $table->string('media')->nullable(); // Can store path or URL
            $table->enum('repeat', ['none', 'daily', 'weekly', 'monthly'])->default('none');
            $table->boolean('send_now')->default(false);
            $table->timestamp('trigger_at')->nullable();
            $table->enum('status', ['scheduled', 'sent', 'failed', 'cancelled'])->default('scheduled');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manual_notifications');
    }
};
