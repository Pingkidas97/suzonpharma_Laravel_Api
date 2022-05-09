<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterLocationPlanVisitablesTable2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('location_plan_visitables', function (Blueprint $table) {
            $table->dropPrimary();
            $table->primary(["visitable_id","visitable_type","locationPlan_id"]);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('location_plan_visitables', function (Blueprint $table) {
            $table->dropPrimary();
            $table->primary(["visitable_id","locationPlan_id"]);
        });
    }
}
