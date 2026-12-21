<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMggrpTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mggrp', function (Blueprint $table) {
            $table->integer('mgGrpId')->primary();
            $table->integer('mgGrpIdZona');
            $table->string('mgGrpNomb', 30);
            $table->string('mgGrpLider', 60);
            $table->string('mgGrpAnf', 60);
            $table->string('mgGrpDir', 50);
            $table->string('mgGrpTelf', 20);
            $table->string('mgGrpMetas', 100)->nullable();
            $table->date('mgGrpFeini')->nullable();
            $table->integer('mgGrpGrpMadre')->nullable();
            $table->string('mgGrpDiasReu', 15)->nullable();
            $table->string('mgGrpHrasReu', 15)->nullable();
            $table->string('mgGrpFreReu', 15)->nullable();
            $table->string('mgGrpTiGrp', 20)->nullable();
            $table->string('mgGrpStatus', 20)->nullable();
            $table->integer('mgGrpMieMay')->nullable();
            $table->integer('mgGrpMieJov')->nullable();
            $table->integer('mgGrpMieAdo')->nullable();
            $table->integer('mgGrpMieNi')->nullable();
            $table->integer('mgGrpMieTotal')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mggrp');
    }
}
