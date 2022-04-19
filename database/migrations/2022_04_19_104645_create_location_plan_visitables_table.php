<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLocationPlanVisitablesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('location_plan_visitables', function (Blueprint $table) {
            $table->foreignId('locationPlan_id')->constrained('location_plans');
            $table->foreignId('visitable_id')->constrained('visitables');
            $table->primary(["visitable_id","locationPlan_id"]);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('location_plan_visitables');
    }
}
