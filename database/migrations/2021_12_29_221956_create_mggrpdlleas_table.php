<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMggrpdlleasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mggrpdlleas', function (Blueprint $table) {
            $table->integer('mgGrpDlleAsCasis');
            $table->integer('mgGrpDlleAsCmie');
            $table->string('mgGrpDlleAsNotas', 50);
            $table->date('mgGrpDlleAsFecha');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mggrpdlleas');
    }
}
