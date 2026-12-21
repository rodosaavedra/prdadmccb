<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMgzonaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mgzona', function (Blueprint $table) {
            $table->integer('mgZonaId')->primary();
            $table->integer('mgZonaIdSec');
            $table->string('mgZonaNomb', 30);
            $table->integer('mgZonaCmie');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mgzona');
    }
}
