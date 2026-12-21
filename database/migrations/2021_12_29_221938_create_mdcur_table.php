<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMdcurTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mdcur', function (Blueprint $table) {
            $table->integer('mdcurid')->primary();
            $table->integer('mdcurclasid');
            $table->string('mdcurnomb', 50);
            $table->string('mdcurmaetit', 100);
            $table->string('mdcurmaesup', 100);
            $table->date('mdcurfeini');
            $table->date('mdcurfefin');
            $table->integer('mdcurfrecclase');
            $table->string('mdcurhraclase', 15);
            $table->integer('mdcurbaja')->default(0);
            $table->string('mdcurnota', 100);
            $table->integer('mdcurgestion')->nullable();
            $table->integer('mdcuract')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mdcur');
    }
}
