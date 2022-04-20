<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterVisitable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('visitables', function (Blueprint $table) {
            $table->dropForeign("visitables_location_id_foreign");
            $table->dropColumn("location_id");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('visitables', function (Blueprint $table) {
            $table->unsignedBigInteger("location_id");
            $table->foreignId('location_id')->constrained('locations');
            $table->foreign("location_id", "visitables_location_id_foreign")->references("id")->on("locations")->onUpdate("cascade")->onDelete("restrict");
        });
    }
}
