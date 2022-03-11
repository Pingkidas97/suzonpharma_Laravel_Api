<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateDoctorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('doctors', function (Blueprint $table) {
            $table->bigInteger("id",false,true);
            $table->foreign("id")->references("id")->on("visitables");
            $table->string('speciality');
            $table->tinyInteger('category',false,true)->default(1);
            $table->timestamps();
        });
        // DB::statement("alter table doctors inherit visitables");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('doctors');
    }
}
