<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterLocationReportVisitablesTable2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('location_report_visitables', function (Blueprint $table) {
            $table->dropPrimary();
            $table->id();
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
            $table->dropPrimary();
            $table->primary(["visitable_id","location_report_id","visitable_type"],"primary_loc_rep_vis");
            $table->dropColumn("id");
        });
    }
}
