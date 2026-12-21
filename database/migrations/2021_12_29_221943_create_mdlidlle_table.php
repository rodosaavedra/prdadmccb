<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMdlidlleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mdlidlle', function (Blueprint $table) {
            $table->integer('mdLiDlleClid')->nullable();
            $table->integer('mdLiDlleCdep')->nullable();
            $table->string('mdLiDlleCargo')->nullable();
            $table->longText('mdLiDlleNotas')->nullable();
            $table->tinyInteger('mdLiDlleBaja');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mdlidlle');
    }
}
