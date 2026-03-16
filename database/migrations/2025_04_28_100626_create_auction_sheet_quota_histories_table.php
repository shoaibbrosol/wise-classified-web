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
        Schema::create('auction_sheet_quota_histories', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('auction_sheet_quota_id')->unsigned();
            $table->integer('old_quota');
            $table->integer('quota');
            $table->date('valid_date');
            $table->string('payment_method');
            $table->string('payment_status')->nullable();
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
        Schema::dropIfExists('auction_sheet_quota_histories');
    }
};
