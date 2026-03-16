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
        Schema::create('car_mela_event_pictures', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('car_mela_event_id');
            $table->foreign('car_mela_event_id')
                ->references('id')
                ->on('car_mela_events')
                ->onDelete('cascade');
            $table->string('name')->nullable();
            $table->string('small_path')->nullable();
            $table->string('larg_path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('car_mela_event_pictures');
    }
};
