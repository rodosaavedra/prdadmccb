<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMdmiedepTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mdmiedep', function (Blueprint $table) {
            $table->integer('mdMieDepCdep')->nullable();
            $table->integer('mdMieDepCmie')->nullable();
            $table->string('mdMieDepTmie', 25)->nullable();
            $table->string('mdMieDepNotas')->nullable();
            $table->integer('mdMieDepBaja')->default(0);
            $table->dateTime('mdMieDepCreated')->nullable();
            $table->dateTime('mdMieDepUpdated')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mdmiedep');
    }
}
