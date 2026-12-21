<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMdmieTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mdmies', function (Blueprint $table) {
            $table->increments('mdMieCmie');
            $table->integer('mdMieCPer')->nullable();
            $table->string('mdMieNmie', 60)->nullable();
            $table->string('mdMieEciv', 15)->nullable();
            $table->string('mdMieDir', 50)->nullable();
            $table->string('mdMieTelf')->nullable();
            $table->string('mdMieCI', 15);
            $table->string('mdMieSexo', 15)->nullable();
            $table->date('mdMieFnac')->default('2001-01-01');
            $table->string('mdMieLnac', 35);
            $table->date('mdMieFConv')->default('2001-01-01');
            $table->string('mdMieLConv', 30)->nullable();
            $table->date('mdMieFBau')->default('2001-01-01');
            $table->string('mdMieLBau', 30)->nullable();
            $table->integer('mdMieHabLen')->default(0);
            $table->integer('mdMieBauES')->default(0);
            $table->string('mdMieClas', 5)->nullable();
            $table->integer('mdMieCfam');
            $table->longText('mdMieObs')->nullable();
            $table->integer('mdMieBaja')->nullable();
            $table->string('mdMieEmail', 40)->nullable();
            $table->integer('mdMieParen')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mdmies');
    }
}
