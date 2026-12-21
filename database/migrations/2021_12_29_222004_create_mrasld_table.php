<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMrasldTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mrasld', function (Blueprint $table) {
            $table->string('mrAsldCas', 25)->nullable();
            $table->dateTime('mrAsldFea')->nullable();
            $table->dateTime('mrAsldHra')->nullable();
            $table->integer('mrAsldCmie')->nullable();
            $table->integer('mrAsldCdep')->nullable();
            $table->string('mrAsldNota')->nullable();
            $table->tinyInteger('mrAsldPre');
            $table->tinyInteger('mrAsldPer');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mrasld');
    }
}
