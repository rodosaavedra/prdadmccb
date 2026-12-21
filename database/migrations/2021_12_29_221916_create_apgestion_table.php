<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApgestionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('apgestion', function (Blueprint $table) {
            $table->integer('id')->default(0)->primary();
            $table->integer('estado')->default(0);
            $table->integer('estadolideres')->default(0);
            $table->integer('estadocursos')->default(0);
            $table->integer('estadotesoreria')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('apgestion');
    }
}
