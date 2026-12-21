<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMdlidTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mdlid', function (Blueprint $table) {
            $table->integer('mdLidClid')->primary();
            $table->integer('mdLidCmie')->nullable();
            $table->integer('mdLidCcar');
            $table->string('mdLidGst', 10)->nullable();
            $table->string('mdLidCurGrp', 30)->default('');
            $table->longText('mdLidNotas')->nullable();
            $table->tinyInteger('mdLidBaja');
            $table->integer('mdLidActi')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mdlid');
    }
}
