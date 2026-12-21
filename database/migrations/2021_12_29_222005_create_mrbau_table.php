<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMrbauTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mrbau', function (Blueprint $table) {
            $table->integer('mrBauCbau')->primary();
            $table->integer('mrBauCmie')->nullable();
            $table->string('mrBauNmie', 60)->nullable();
            $table->integer('mrBauCcn')->nullable();
            $table->string('mrBauLbau', 20)->nullable();
            $table->dateTime('mrBauFbau')->nullable();
            $table->string('mrBauCexp', 15)->nullable();
            $table->dateTime('mrBauFexp')->nullable();
            $table->longText('mrBauNotas')->nullable();
            $table->string('mrBauPtor', 130)->nullable();
            $table->string('mrBauIgle', 100)->nullable();
            $table->string('mrBauDir', 100)->nullable();
            $table->string('mrBauNap', 60)->nullable();
            $table->string('mrBauNam', 60)->nullable();
            $table->string('mrBauCexpd', 20)->nullable();
            $table->string('mrBauCexpp', 20)->nullable();
            $table->string('mrBauReigl', 20)->nullable();
            $table->string('mrBauLuigl', 20)->nullable();
            $table->string('mrBauCI', 15)->nullable();
            $table->string('mrBauLbaud', 20)->nullable();
            $table->string('mrBauLbaup', 20)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mrbau');
    }
}
