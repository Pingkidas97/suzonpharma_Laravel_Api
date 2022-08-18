<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterAllowencesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('allowences', function (Blueprint $table) {
            $table->bigInteger('designation_id')->unsigned();
            $table->foreign('designation_id','designation_allowance')->references('id')->on('deesignations');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('allowences', function (Blueprint $table) {
            $table->dropForeign('designation_allowance');
            $table->dropColumn('designation_id');
        });
    }
}
