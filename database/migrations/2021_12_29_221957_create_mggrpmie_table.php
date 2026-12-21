<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMggrpmieTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mggrpmie', function (Blueprint $table) {
            $table->integer('mgGrpMieCgrp');
            $table->integer('mgGrpMieCmie');
            $table->string('mgGrpMieCargo', 30);
            $table->string('mgGrpMieNmie', 50);
            $table->string('mgGrpMieDir', 50);
            $table->string('mgGrpMieTelf', 20);
            $table->date('mgGrpMieFconv');
            $table->date('mgGrpMieFnac');
            $table->integer('mgGrpMieBauAgua');
            $table->integer('mgGrpMieBauES');
            $table->string('mgGrpMieEciv', 15);
            $table->string('mgGrpMieClas', 20);
            $table->string('mgGrpMieNotas', 50);
            $table->integer('mgGrpMieBaja')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mggrpmie');
    }
}
