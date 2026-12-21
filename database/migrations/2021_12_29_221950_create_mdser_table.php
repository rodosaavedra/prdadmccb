<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMdserTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mdser', function (Blueprint $table) {
            $table->integer('mdSerCser')->nullable();
            $table->string('mdSerNom', 50)->nullable();
            $table->string('mdSerDesc')->nullable();
            $table->string('mdSerHraI', 10)->nullable();
            $table->string('mdSerHraF', 10)->nullable();
            $table->string('mdSerDia', 25)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mdser');
    }
}
