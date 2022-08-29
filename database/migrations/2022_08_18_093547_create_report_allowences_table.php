<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReportAllowencesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('report_allowences', function (Blueprint $table) {
            $table->foreignId('report_id')->constrained('reports');
            $table->float("daily_allowence", 7, 2);
            $table->float("tr_allowence", 9, 2);
            $table->timestamps();
            $table->primary('report_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('report_allowences');
    }
}
