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
        Schema::create('auction_sheet_details', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_id')->nullable();
            $table->string('name');
            $table->string('email');
            $table->integer('phone_number');
            $table->string('chassis_number');
            $table->string('payment_method');
            $table->string('payment_status');
            $table->string('transaction_number')->nullable();
            $table->string('image1')->nullable();
            $table->string('image2')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('auction_sheet_details');
    }
};
