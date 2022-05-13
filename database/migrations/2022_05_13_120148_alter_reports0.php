<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterReports0 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropColumn("visitable_id");
            $table->foreignId('type_id')->constrained('works')->nullable();
            $table->enum('duration', ['half', 'full'])->default('full');
            $table->tinyInteger('status',false,true)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->foreignId('visitable_id')->constrained('visitables');
            $table->dropColumn("type_id");
            $table->dropColumn("duration");
            $table->dropColumn("status");
        });
    }
}
