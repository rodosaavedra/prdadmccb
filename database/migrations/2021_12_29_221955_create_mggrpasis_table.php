<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMggrpasisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mggrpasis', function (Blueprint $table) {
            $table->integer('mgGrpAsisCasis')->primary();
            $table->integer('mgGrpAsisCgrp');
            $table->string('mgGrpAsisTema', 50);
            $table->string('mgGrpAsisMa', 50);
            $table->date('mgGrpAsisFecha');
            $table->integer('mgGrpAsisMay');
            $table->integer('mgGrpAsisJov');
            $table->integer('mgGrpAsisAdo');
            $table->integer('mgGrpAsisNi');
            $table->integer('mgGrpAsisVisi');
            $table->integer('mgGrpAsisNvos');
            $table->integer('mgGrpAsisHnosMay');
            $table->integer('mgGrpAsisHnosMen');
            $table->integer('mgGrpAsisOfrenda');
            $table->integer('mgGrpAsisAsTotal');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mggrpasis');
    }
}
