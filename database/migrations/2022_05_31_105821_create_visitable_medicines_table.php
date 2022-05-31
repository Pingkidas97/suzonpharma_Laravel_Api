<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVisitableMedicinesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('visitable_medicines', function (Blueprint $table) {
            $table->foreignId("location_report_visitables_id")->constrained("location_report_visitables");
            $table->foreignId("medicine_id")->constrained("medicines");
            $table->primary(["location_report_visitables_id","medicine_id"],"primary_visitable_medicines");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('visitable_medicines');
    }
}
