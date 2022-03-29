<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('imei')->unique()->nullable();
            $table->string('phone')->unique();
            $table->string('email')->unique();
            $table->string('password');
            $table->date('doj');
            $table->date('dol')->nullable();
            $table->tinyInteger('status',false,true)->default(1);
            $table->foreignId('location_id')->constrained('locations');
            $table->foreignId('designation_id')->constrained('deesignations');
            $table->bigInteger('user_id')->constrained('users');
            $table->bigInteger('manager_id',false,true)->nullable();
            // $table->foreign('manager_id')->references('id')->on('employees');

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
        Schema::dropIfExists('employees');
    }
}
