<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMrdedTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mrded', function (Blueprint $table) {
            $table->integer('mrDedCded')->primary()->unique();
            $table->integer('mrDedCper')->nullable();
            $table->integer('mrDedCcn')->nullable();
            $table->string('mrDedNomb', 50)->nullable();
            $table->string('mrDedSexo', 10)->nullable();
            $table->string('mrDedIglesia', 50)->nullable();
            $table->string('mrDedHrd', 20)->nullable();
            $table->dateTime('mrDedFed')->nullable();
            $table->string('mrDedPtor', 70)->nullable();
            $table->dateTime('mrDedFcert')->nullable();
            $table->string('mrDedLcert', 25)->nullable();
            $table->longText('mrDedObserv')->nullable();
            $table->string('mrDedIgle', 100)->nullable();
            $table->string('mrDedDir', 100)->nullable();
            $table->string('mrDedNap', 60)->nullable();
            $table->string('mrDedNam', 60)->nullable();
            $table->string('mrDedReigl', 20)->nullable();
            $table->string('mrDedLuigl', 20)->nullable();
            $table->string('mrDedLcertd', 20)->nullable();
            $table->string('mrDedLcertp', 20)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mrded');
    }
}
