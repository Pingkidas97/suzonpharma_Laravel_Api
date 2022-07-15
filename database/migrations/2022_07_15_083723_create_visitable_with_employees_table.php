<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVisitableWithEmployeesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('visitable_with_employees', function (Blueprint $table) {
            $table->foreignId("location_report_visitables_id")->constrained("location_report_visitables");
            $table->foreignId("employee_id")->constrained("employees");
            $table->primary(["location_report_visitables_id","employee_id"],"primary_visitable_with_employees");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('visitable_with_employees');
    }
}
