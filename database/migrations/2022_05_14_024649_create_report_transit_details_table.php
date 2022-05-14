<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Report;

class CreateReportTransitDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('report_transit_details', function (Blueprint $table) {
            $table->string("transport_mode",255);
            $table->float("distance", 6, 2);
            $table->foreignIdFor(Report::class);
            $table->primary("report_id");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('report_transit_details');
    }
}