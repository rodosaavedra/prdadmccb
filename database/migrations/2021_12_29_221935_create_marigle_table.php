<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMarigleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('marigle', function (Blueprint $table) {
            $table->integer('maRIgleCod')->primary();
            $table->string('maRIgleNomb', 50);
            $table->string('maRIgleDir', 50);
            $table->string('maRIgleCiu', 20);
            $table->string('maRIgleProv', 20);
            $table->string('maRIglePais', 20);
            $table->string('maRIgleTelf', 20);
            $table->string('maRIgleReGov', 20);
            $table->string('maRIgleCodPos', 10);
            $table->string('maRIgleFax', 10);
            $table->string('maRIgleEmail', 50);
            $table->string('maRIgleWeb', 50);
            $table->string('maRIgleInfoAdi', 50);
            $table->string('maRIgleRegIgle', 10);
            $table->string('maRIgleNombCorto', 25);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('marigle');
    }
}
