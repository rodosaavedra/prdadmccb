<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMadepTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('madep', function (Blueprint $table) {
            $table->integer('maDepCdep')->primary();
            $table->string('maDepNdep', 60)->nullable();
            $table->dateTime('maDepFini')->nullable();
            $table->integer('maDepCant')->default(0);
            $table->longText('maDepObs')->nullable();
            $table->string('maDepTdep', 15)->nullable();
            $table->integer('maDepLun')->default(0);
            $table->integer('maDepMar')->default(0);
            $table->integer('maDepMie')->default(0);
            $table->integer('maDepJue')->default(0);
            $table->integer('maDepVie')->default(0);
            $table->integer('maDepSab')->default(0);
            $table->integer('maDepDom')->default(0);
            $table->integer('maDepDiar')->default(0);
            $table->integer('madepedu')->default(0);
            $table->integer('madepbaja')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('madep');
    }
}
