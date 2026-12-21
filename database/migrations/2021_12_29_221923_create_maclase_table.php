<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMaclaseTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('maclase', function (Blueprint $table) {
            $table->integer('maclaseid')->primary();
            $table->integer('maclasedep');
            $table->string('maclasenomb', 30);
            $table->string('maclaseclasif', 30);
            $table->integer('maclasebaja');
            $table->string('maclasenota', 100);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('maclase');
    }
}
