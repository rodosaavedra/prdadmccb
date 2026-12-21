<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMacatTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('macat', function (Blueprint $table) {
            $table->string('maCatCcat', 5);
            $table->string('maCatClas', 10)->primary();
            $table->string('maCatNcat', 30)->nullable();
            $table->string('maCatEdad', 20);
            $table->integer('maCatCant');
            $table->integer('maCatTmie');
            $table->string('maCatSexo', 10);
            $table->integer('maCatActi')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('macat');
    }
}
