<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMacurasisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('macurasis', function (Blueprint $table) {
            $table->integer('macurasisid')->primary();
            $table->string('macurasismae', 60)->nullable();
            $table->integer('macurasiscurid');
            $table->date('macurasisfecha');
            $table->integer('macurasisasis')->default(0);
            $table->integer('macurasismie')->default(0);
            $table->integer('macurasisvisi')->default(0);
            $table->integer('macurasisofrenda')->default(0);
            $table->integer('macurasisparticip')->default(0);
            $table->integer('macurasisbiblia')->default(0);
            $table->integer('macurasistarea')->default(0);
            $table->string('macurasisnota', 200)->default('nn');
            $table->integer('macurasisbaja')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('macurasis');
    }
}
