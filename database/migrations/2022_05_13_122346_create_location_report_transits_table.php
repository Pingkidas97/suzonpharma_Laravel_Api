<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLocationReportTransitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('location_report_transits', function (Blueprint $table) {
            $table->foreignId('location_report_id')->constrained('location_reports');
            $table->enum('transitType', ['to', 'from']);
            $table->primary("location_report_id");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('location_report_transits');
    }
}
