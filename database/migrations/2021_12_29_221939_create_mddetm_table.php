<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMddetmTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mddetm', function (Blueprint $table) {
            $table->integer('mdDetMCdet')->nullable();
            $table->integer('mdDetMCmie')->nullable();
            $table->string('mdDetMNomb', 60)->nullable();
            $table->string('mdDetMCargo', 20)->nullable();
            $table->string('mdDetMGestion', 15)->nullable();
            $table->string('mdDetMTipo', 15)->nullable();
            $table->longText('mdDetMNotas')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mddetm');
    }
}
