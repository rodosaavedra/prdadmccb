<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMdrepomieTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mdrepomie', function (Blueprint $table) {
            $table->string('codtmie', 20);
            $table->string('nomtmie', 50);
            $table->string('sexo', 20);
            $table->string('codclasif', 20);
            $table->string('nomclasif', 50);
            $table->string('cantidad', 20);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mdrepomie');
    }
}
