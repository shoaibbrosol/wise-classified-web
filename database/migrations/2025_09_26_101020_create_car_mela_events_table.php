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
        Schema::create('car_mela_events', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
            $table->enum('type', ['sell', 'display']);
            $table->string('name');
            $table->string('contact_number')->nullable();
            $table->string('email')->nullable();

            $table->string('make')->nullable();
            $table->string('model')->nullable();
            $table->string('variant')->nullable();
            $table->string('engine_capacity')->nullable();
            $table->string('chassis_number')->nullable()->index();
            $table->string('ride_number')->nullable()->index();
            $table->string('year_of_manufacture')->nullable();
            $table->integer('mileage')->nullable();
            $table->double('price')->nullable();
            $table->string('transmission')->nullable();
            $table->string('zero_to_hundred')->nullable();
            $table->string('horsepower')->nullable();
            $table->string('top_speed')->nullable();
            $table->text('whats_cool')->nullable();
            $table->string('inspection_report_path')->nullable();
            $table->string('auction_sheet_report_path')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('car_mela_events');
    }
};
