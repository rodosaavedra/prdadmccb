<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMacurasdlleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('macurasdlle', function (Blueprint $table) {
            $table->integer('macurasdlleid');
            $table->integer('macurasdllecmie');
            $table->string('macurasdlleasis', 1);
            $table->string('macurasdllepuntual', 1)->default('P');
            $table->integer('macurasdlleofr')->default(0);
            $table->integer('macurasdlleparti')->default(0);
            $table->string('macurasdllebiblia', 1);
            $table->string('macurasdlletarea', 1);
            $table->integer('macurasdllebaja')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('macurasdlle');
    }
}
