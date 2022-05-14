<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Report;
use App\Models\Chemist;

class CreateReportClosingWorkDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('report_closing_work_details', function (Blueprint $table) {
            $table->foreignIdFor(Report::class);
            $table->primary("report_id");
            $table->float("order_value",10,2);
            $table->foreignIdFor(Chemist::class);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('report_closing_work_details');
    }
}
