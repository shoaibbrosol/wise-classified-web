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
        Schema::table('auction_sheet_details', function (Blueprint $table) {
            $table->bigInteger('auction_sheet_id')->unsigned()->nullable()->after('id');
            $table->index(['auction_sheet_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('auction_sheet_details', function (Blueprint $table) {
            $table->dropIndex(['auction_sheet_id']);
            $table->dropColumn('auction_sheet_id');
        });
    }
};
