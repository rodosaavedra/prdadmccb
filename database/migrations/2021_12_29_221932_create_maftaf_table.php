<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMaftafTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('maftaf', function (Blueprint $table) {
            $table->integer('mafTAFId')->primary();
            $table->string('mafTAFNomb', 35);
            $table->string('mafTAFDesc', 50);
            $table->integer('mafTAFBaja');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('maftaf');
    }
}
