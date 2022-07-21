<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterLocationReportVisitables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('location_report_visitables', function (Blueprint $table) {
            $table->float("lat",10, 7);
            $table->float("long",10,7);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('location_report_visitables', function (Blueprint $table) {
            $table->dropColumn(["lat","long"]);
        });
    }
}
