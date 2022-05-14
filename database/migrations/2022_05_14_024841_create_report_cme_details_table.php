<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Report;

class CreateReportCmeDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('report_cme_details', function (Blueprint $table) {
            $table->foreignIdFor(Report::class);
            $table->primary("report_id");
            $table->float("cost",8,2);
            $table->tinyInteger("visit_count");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('report_cme_details');
    }
}
