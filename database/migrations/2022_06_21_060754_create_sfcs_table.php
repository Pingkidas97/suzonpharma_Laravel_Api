<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSfcsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sfcs', function (Blueprint $table) {
            $table->foreignId('location_id1')->constrained('locations');
            $table->foreignId('location_id2')->constrained('locations');
            $table->primary(["location_id1","location_id2"]);
            $table->decimal('distance',7,2);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sfcs');
    }
}
