<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMenuPerfilTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('menu_perfil', function (Blueprint $table) {
            $table->integer('id')->primary();
            $table->dateTime('created')->nullable();
            $table->dateTime('updated')->nullable();
            $table->integer('menu_id')->index('menu_id');
            $table->integer('perfil_id')->index('perfil_id');
            $table->integer('agregar')->default(0);
            $table->integer('actualizar')->default(0);
            $table->integer('eliminar')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('menu_perfil');
    }
}
