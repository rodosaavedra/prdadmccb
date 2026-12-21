<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMgrepoasisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mgrepoasis', function (Blueprint $table) {
            $table->string('codigo', 15);
            $table->string('nombre', 60);
            $table->string('fecha1', 15);
            $table->string('fecha2', 15);
            $table->string('fecha3', 15);
            $table->string('fecha4', 15);
            $table->string('fecha5', 15);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mgrepoasis');
    }
}
