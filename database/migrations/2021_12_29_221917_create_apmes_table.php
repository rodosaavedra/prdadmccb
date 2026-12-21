<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApmesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('apmes', function (Blueprint $table) {
            $table->string('apmescod', 8)->default('')->primary();
            $table->string('apmesdesc', 10)->nullable();
            $table->date('apmesfeini')->nullable();
            $table->date('apmesfefin')->nullable();
            $table->integer('apmesstatus')->default(0);
            $table->integer('apmesdias')->default(0);
            $table->integer('apmesactivo')->default(0);
            $table->string('apmesmes', 2)->nullable();
            $table->string('apmesgestion', 4)->nullable();
            $table->integer('apmessab');
            $table->integer('apmesdomfer');
            $table->integer('apmesdiashab');
            $table->integer('apmeshrassab')->default(0);
            $table->integer('apmeshrashab')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('apmes');
    }
}
