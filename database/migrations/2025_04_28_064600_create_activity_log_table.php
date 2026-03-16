<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateActivityLogTable extends Migration
{
    public function up()
    {
        if (!Schema::connection(config('activitylog.database_connection'))
            ->hasTable(config('activitylog.table_name'))) {
             Schema::connection(config('activitylog.database_connection'))->create(config('activitylog.table_name'), function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('log_name')->nullable();
            $table->text('description');
            $table->nullableMorphs('subject', 'subject');
            $table->nullableMorphs('causer', 'causer');
            $table->json('properties')->nullable();
            $table->timestamps();
            $table->index('log_name');
        });
        }

        if (!Schema::connection(config('activitylog.database_connection'))
            ->hasColumn(config('activitylog.table_name'), 'event')) {
            Schema::connection(config('activitylog.database_connection'))
                ->table(config('activitylog.table_name'), function (Blueprint $table) {
                    $table->string('event')->nullable()->after('subject_type');
                });
        }

        if (!Schema::connection(config('activitylog.database_connection'))
            ->hasColumn(config('activitylog.table_name'), 'batch_uuid')) {
            Schema::connection(config('activitylog.database_connection'))
                ->table(config('activitylog.table_name'), function (Blueprint $table) {
                    $table->uuid('batch_uuid')->nullable()->after('properties');
                });
        }


    }

    public function down()
    {
        Schema::connection(config('activitylog.database_connection'))->dropIfExists(config('activitylog.table_name'));
    }
}
