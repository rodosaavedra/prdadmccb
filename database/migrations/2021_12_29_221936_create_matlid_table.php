<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMatlidTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('matlid', function (Blueprint $table) {
            $table->integer('maTlidCod')->primary();
            $table->string('maTlidNom', 25);
            $table->string('maTlidDesc', 50);
            $table->integer('maTlidBaja');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('matlid');
    }
}
