<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMarcnTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('marcn', function (Blueprint $table) {
            $table->integer('mdRCNCcn')->primary();
            $table->integer('mdRCNCper')->nullable();
            $table->date('mdRCNFnac')->nullable();
            $table->string('mdRCNLnac', 25)->nullable();
            $table->string('mdRCNRciv', 15)->nullable();
            $table->string('mdRCNLib', 10)->nullable();
            $table->integer('mdRCNPart')->nullable();
            $table->integer('mdRCNFolio')->nullable();
            $table->string('mdRCNExp', 25)->nullable();
            $table->date('mdRCNFexp')->nullable();
            $table->string('mdRCNNomP', 60)->nullable();
            $table->string('mdRCNNomM', 60)->nullable();
            $table->string('mdRCNLnacd', 20)->nullable();
            $table->string('mdRCNLnacp', 20)->nullable();
            $table->string('mdRCNSexo', 15)->nullable();
            $table->string('mdRCNExpd', 20)->nullable();
            $table->string('mdRCNExpp', 20)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('marcn');
    }
}
