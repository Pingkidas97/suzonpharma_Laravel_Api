<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterEmployeeVisitableTabl3 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('employee_visitable', function (Blueprint $table) {
            $table->foreignId('category_id')->constrained('visitable_categories')->default(1);
            $table->dropColumn("category");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('employee_visitable', function (Blueprint $table) {
            $table->dropColumn("category_id");
            $table->tinyInteger("category");
        });
    }
}
