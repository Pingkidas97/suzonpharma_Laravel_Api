<?php

use App\Models\Visitable;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterLocationPlanVisitablesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('location_plan_visitables', function (Blueprint $table) {
            $table->dropForeign("location_plan_visitables_locationplan_id_foreign");
            $table->string("visitable_type")->default(Visitable::class);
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
            $table->dropColumn("visitable_type");
            $table->foreign("visitable_id", "location_plan_visitables_locationplan_id_foreign")->references("id")->on("visitables");
        });
    }
}
