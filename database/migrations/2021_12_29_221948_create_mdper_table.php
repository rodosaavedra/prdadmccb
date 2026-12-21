<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMdperTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mdpers', function (Blueprint $table) {
            $table->increments('mdPerCPer')->primary();
            $table->integer('mdPerClasf')->default(0);
            $table->string('mdPerNomb', 25)->nullable();
            $table->string('mdPerAPat', 25)->nullable();
            $table->string('mdPerAMat', 25)->nullable();
            $table->string('mdPerACas', 25)->nullable();
            $table->string('mdPerCI', 25)->nullable();
            $table->date('mdPerFnac')->default('2001-01-01');
            $table->string('mdPerLnac', 25)->nullable();
            $table->string('mdPerSexo', 15)->nullable();
            $table->timestamp('created_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mdpers');
    }
}
