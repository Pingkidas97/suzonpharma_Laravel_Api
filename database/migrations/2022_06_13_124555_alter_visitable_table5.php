<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterVisitableTable5 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('visitables', function (Blueprint $table) {
            $table->dropUnique("visitables_email_unique");
            $table->string('email')->nullable()->change();
            $table->date("dob")->nullable()->change();
            $table->dropColumn("status");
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
            $table->tinyInteger("status");
            $table->date("dob")->nullable(FALSE)->change();
            $table->string("email")->nullable(FALSE)->change();
            $table->unique("email", "vistables_email_unique");
        });
    }
}
