<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLocationVisitable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('location_visitable', function (Blueprint $table) {
            $table->foreignId("visitable_id")->constrained("visitables");
            $table->foreignId("location_id")->constrained("locations");
            $table->primary(["visitable_id","location_id"]);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('location_visitable');
    }
}
