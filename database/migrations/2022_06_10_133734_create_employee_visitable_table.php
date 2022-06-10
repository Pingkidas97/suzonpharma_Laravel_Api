<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeeVisitableTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employee_visitable', function (Blueprint $table) {
            $table->foreignId("employee_id")->constrained("employees");
            $table->foreignId("visitable_id")->constrained("visitables");
            $table->tinyInteger("status");
            $table->tinyInteger("category");
            $table->primary(["employee_id","visitable_id"]);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('employee_visitable');
    }
}
