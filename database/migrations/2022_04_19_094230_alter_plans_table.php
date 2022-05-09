<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterPlansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('plans', function (Blueprint $table) {
            $table->dropUnique("plans_plan_date_planable_id_employee_id_unique");
            $table->dropColumn("planable_id");
            $table->dropColumn("planable_type");
            $table->foreignId('type_id')->constrained('works')->nullable();
            $table->enum('duration', ['half', 'full'])->default('full');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('plans', function (Blueprint $table) {
            //
        });
    }
}
