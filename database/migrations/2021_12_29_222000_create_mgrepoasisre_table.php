<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMgrepoasisreTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mgrepoasisre', function (Blueprint $table) {
            $table->string('codigo', 10);
            $table->string('nombre', 30);
            $table->string('fecha1', 10);
            $table->string('fecha2', 10);
            $table->string('fecha3', 10);
            $table->string('fecha4', 10);
            $table->string('fecha5', 10);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mgrepoasisre');
    }
}
