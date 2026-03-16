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
        Schema::table('auction_sheet_quotas', function (Blueprint $table) {
            $table->json('user_snapshot')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('auction_sheet_quotas', function (Blueprint $table) {
            $table->dropColumn('user_snapshot');
        });
    }
};
