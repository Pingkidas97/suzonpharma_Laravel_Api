<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFieldworksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('fieldworks', function (Blueprint $table) {
            $table->bigInteger("work_id",false,true);
            $table->foreign("work_id")->references("id")->on("works");
            $table->tinyInteger('field')->unsigned();
            $table->tinyInteger('count')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('fieldworks');
    }
}
