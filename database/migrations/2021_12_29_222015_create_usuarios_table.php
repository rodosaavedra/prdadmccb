<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsuariosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->integer('codigo')->primary();
            $table->string('name', 100);
            $table->dateTime('created');
            $table->dateTime('updated');
            $table->string('nombre', 200);
            $table->string('clave', 200);
            $table->string('tipo', 200);
            $table->string('email', 100);
            $table->integer('perfil_id');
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
        Schema::dropIfExists('usuarios');
    }
}
