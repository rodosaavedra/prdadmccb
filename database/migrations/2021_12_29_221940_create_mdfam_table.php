<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMdfamTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mdfams', function (Blueprint $table) {
            $table->integer('mdFamCfam')->primary();
            $table->string('mdFamDfam', 50);
            $table->integer('mdFamNInt');
            $table->string('mdFamPadre', 50);
            $table->string('mdFamMadre', 50);
            $table->string('mdFamDir', 50);
            $table->string('mdFamTelf', 25);
            $table->string('mdFamNotas', 100);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mdfams');
    }
}
