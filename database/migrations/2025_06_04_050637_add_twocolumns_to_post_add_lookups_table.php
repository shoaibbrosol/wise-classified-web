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
        Schema::table('post_add_lookups', function (Blueprint $table) {

            $table->boolean('is_popular')->nullable()->default(0)->after('engine_capacity');
            $table->integer('sort_by')->nullable()->after('is_popular');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('post_add_lookups', function (Blueprint $table) {
            $table->dropColumn(['is_popular', 'sort_by']);
        });
    }
};
