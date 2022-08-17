<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAllowencesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('allowences', function (Blueprint $table) {
            $table->id();
            $table->float("hq_allowence", 7, 2);
            $table->float("ex_st_allowence", 7, 2);
            $table->float("out_st_allowence", 7, 2);
            $table->float("tr_allowence", 7, 2);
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
        Schema::dropIfExists('allowences');
    }
}
