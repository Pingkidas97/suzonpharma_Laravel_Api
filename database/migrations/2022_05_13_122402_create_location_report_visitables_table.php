<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLocationReportVisitablesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('location_report_visitables', function (Blueprint $table) {
            $table->foreignId('location_report_id')->constrained('location_reports');
            $table->foreignId('visitable_id')->constrained('visitables');
            $table->string("visitable_type")->default(Visitable::class);
            $table->primary(["visitable_id","location_report_id","visitable_type"],"primary_loc_rep_vis");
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
        Schema::dropIfExists('location_report_visitables');
    }
}
