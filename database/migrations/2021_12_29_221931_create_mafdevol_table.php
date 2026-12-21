<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMafdevolTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mafdevol', function (Blueprint $table) {
            $table->integer('mafDevolId')->primary();
            $table->integer('mafDevolIdAsigns');
            $table->integer('mafDevolIdAF');
            $table->integer('mafDevolCmie');
            $table->string('mafDevolResp', 50);
            $table->date('mafDevolFecha');
            $table->string('mafDevolMotivo', 100);
            $table->string('mafDevolObser', 100);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mafdevol');
    }
}
