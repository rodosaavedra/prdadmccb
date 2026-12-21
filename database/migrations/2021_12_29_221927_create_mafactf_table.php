<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMafactfTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mafactf', function (Blueprint $table) {
            $table->integer('Id')->primary();
            $table->string('mafActFId', 30);
            $table->string('mafActFLoc', 5)->nullable();
            $table->integer('mafActFIdArea');
            $table->integer('mafActFIdTAF');
            $table->string('mafActFUsr', 50)->nullable();
            $table->string('mafActFDesc', 100)->nullable();
            $table->string('mafActFColor', 15)->nullable();
            $table->integer('mafActFCant')->default(0);
            $table->string('mafActFObser', 100)->nullable();
            $table->date('mafActFFecha')->nullable();
            $table->string('mafActFMon', 15)->nullable();
            $table->integer('mafActFTCam')->default(0);
            $table->string('mafActFEstado', 15)->nullable();
            $table->integer('mafActFVComp')->default(0);
            $table->string('mafActFSit', 30)->nullable();
            $table->string('mafActFFeBaja', 15)->nullable();
            $table->string('mafActFIdProv', 35)->nullable();
            $table->string('mafActFResp', 60)->nullable();
            $table->integer('mafActFValAjAcu')->default(0);
            $table->integer('mafActFDeprAcum')->default(0);
            $table->integer('mafActFVUtil')->default(0);
            $table->string('mafActFDlle', 100)->nullable();
            $table->string('mafActFMarca', 20)->nullable();
            $table->string('mafActFModelo', 20)->nullable();
            $table->string('mafActFSerie', 20)->nullable();
            $table->integer('mafActFNroCta')->default(0);
            $table->integer('mafActFNoAjus')->default(0);
            $table->string('mafActFPiso', 20)->nullable();
            $table->integer('mafActFBaja')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mafactf');
    }
}
