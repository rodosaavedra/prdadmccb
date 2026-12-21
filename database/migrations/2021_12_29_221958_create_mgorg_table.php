<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMgorgTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mgorg', function (Blueprint $table) {
            $table->string('area', 30);
            $table->string('seccion', 30);
            $table->string('zona', 30);
            $table->string('grupo', 30);
            $table->string('lider', 30);
            $table->string('miembro', 30);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mgorg');
    }
}
