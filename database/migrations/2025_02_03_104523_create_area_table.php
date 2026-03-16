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
        Schema::create('areas', function (Blueprint $table) {
            $table->id();
            $table->integer('city_id')->unsigned()->nullable();
            $table->string('country_code')->nullable();
            $table->json('name');
            $table->bigInteger('population')->nullable();
            $table->boolean('active')->nullable()->default('1');
            $table->timestamps();


            $table->index(['country_code']);
            $table->index(['active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('areas');
    }
};
