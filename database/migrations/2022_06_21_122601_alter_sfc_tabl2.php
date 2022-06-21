<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterSfcTabl2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sfcs', function (Blueprint $table) {
            $table->index("location_id1", "sfcs_location_id1_foreign");
            $table->dropPrimary();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sfcs', function (Blueprint $table) {
            $table->primary(["location_id1","location_id2"]);
        });
    }
}
