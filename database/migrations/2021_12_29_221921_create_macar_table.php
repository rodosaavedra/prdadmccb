<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMacarTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('macar', function (Blueprint $table) {
            $table->integer('maCarCcar')->primary();
            $table->integer('maCarCdep');
            $table->string('maCarNom', 25);
            $table->string('maCarDesc', 100);
            $table->integer('maCarAct');
            $table->integer('maCarBaja');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('macar');
    }
}
