<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterLocationVisitableTable2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('location_visitable', function (Blueprint $table) {
            $table->decimal('lat',5,2)->nullable()->change();
            $table->decimal('long',5,2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('location_visitable', function (Blueprint $table) {
            $table->decimal('lat',5,2)->nullable(false)->change();
            $table->decimal('long',5,2)->nullable(false)->change();
        });
    }
}
