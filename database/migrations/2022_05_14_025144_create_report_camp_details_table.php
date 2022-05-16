<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Report;
use App\Models\Doctor;

class CreateReportCampDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('report_camp_details', function (Blueprint $table) {
            $table->foreignIdFor(Report::class);
            $table->primary("report_id");
            $table->foreignIdFor(Doctor::class);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('report_camp_details');
    }
}
