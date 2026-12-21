<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMdpasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mdpas', function (Blueprint $table) {
            $table->integer('mdPasCpas')->primary();
            $table->integer('mdPasCmie');
            $table->string('mdPasReg', 10);
            $table->string('mdPasCargo', 30);
            $table->date('mdPasFeIniAc');
            $table->string('mdPasNotas', 100);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mdpas');
    }
}
