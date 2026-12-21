<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMdmiecurTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mdmiecur', function (Blueprint $table) {
            $table->integer('mdmiecurid');
            $table->integer('mdmiecurcmie');
            $table->string('mdmiecurnomb', 100);
            $table->integer('mdmiecurcom')->default(0);
            $table->date('mdmiecurfecom');
            $table->integer('mdmiecureval')->default(0);
            $table->integer('mdmiecurbaja')->default(0);
            $table->string('mdmiecurnotas', 100)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mdmiecur');
    }
}
