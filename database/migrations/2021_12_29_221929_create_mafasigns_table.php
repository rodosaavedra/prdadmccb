<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMafasignsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mafasigns', function (Blueprint $table) {
            $table->integer('mafAsignsId')->primary();
            $table->integer('mafAsignsIdAF');
            $table->integer('mafAsignsCmie');
            $table->string('mafAsignsResp', 50);
            $table->date('mafAsignsFecha');
            $table->integer('mafAsignsCdep')->nullable();
            $table->string('mafAsignsObser', 100);
            $table->integer('mafAsignsBaja')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mafasigns');
    }
}
