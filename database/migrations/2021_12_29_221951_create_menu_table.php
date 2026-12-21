<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMenuTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('menu', function (Blueprint $table) {
            $table->integer('id')->primary();
            $table->string('name', 100);
            $table->dateTime('created')->nullable();
            $table->dateTime('updated')->nullable();
            $table->string('forma', 50);
            $table->string('nomcomp', 50);
            $table->string('nommenu', 50);
            $table->integer('orden');
            $table->integer('modulo')->default(0);
            $table->integer('baja')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('menu');
    }
}
