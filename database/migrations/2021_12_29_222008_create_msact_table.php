<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMsactTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('msact', function (Blueprint $table) {
            $table->integer('msActId');
            $table->integer('msActCdep');
            $table->integer('msActClid');
            $table->integer('msActNroAsis');
            $table->string('msActActi', 100);
            $table->string('msActDlleActi', 200);
            $table->date('msActFecha');
            $table->dateTime('msActHraIni');
            $table->dateTime('msActHraFin');
            $table->date('msActFeProg');
            $table->integer('msActCumpl');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('msact');
    }
}
