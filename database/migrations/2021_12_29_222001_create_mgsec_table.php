<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMgsecTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mgsec', function (Blueprint $table) {
            $table->integer('mgSecId')->primary();
            $table->integer('mgSecIdArea');
            $table->string('mgSecNomb', 30);
            $table->integer('mgSecCmie');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mgsec');
    }
}
