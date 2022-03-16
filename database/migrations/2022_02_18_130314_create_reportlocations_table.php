<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReportlocationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reportlocations', function (Blueprint $table) {
            $table->bigInteger("id",false,true);
            $table->foreign("id")->references("id")->on("reports");
            $table->decimal('lat');
            $table->decimal('long');
            $table->decimal("accuracy");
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
        Schema::dropIfExists('reportlocations');
    }
}
