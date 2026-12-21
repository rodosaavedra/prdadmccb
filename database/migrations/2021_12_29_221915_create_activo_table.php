<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateActivoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('activo', function (Blueprint $table) {
            $table->string('id', 8)->default('')->primary()->unique();
            $table->string('gestion', 4)->nullable();
            $table->string('desc', 15)->nullable();
            $table->integer('estado')->default(0);
            $table->integer('tipo')->nullable();
            $table->integer('enuso')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('activo');
    }
}
