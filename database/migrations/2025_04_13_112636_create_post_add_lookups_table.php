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
        Schema::create('post_add_lookups', function (Blueprint $table) {
            $table->id();
            $table->string('make')->nullable();
            $table->string('model')->nullable();
            $table->string('variant')->nullable();
            $table->string('category')->nullable();
            $table->string('engine_capacity')->nullable();
            $table->string('number_of_doors')->nullable();
            $table->string('transmission')->nullable();
            $table->string('engine_type')->nullable();
            $table->string('assembly')->nullable();
            $table->string('seating_capacity')->nullable();
            $table->string('title')->nullable();
            $table->longText('description')->nullable();
            $table->string('price')->nullable();
            $table->string('mileage')->nullable();
            $table->string('year')->nullable();
            $table->string('condition')->nullable();
            $table->json('color')->nullable();
            $table->json('features')->nullable();
            $table->timestamps();
            $table->index('make');
            $table->index('model');
            $table->index('variant');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('post_add_lookups');
    }
};
