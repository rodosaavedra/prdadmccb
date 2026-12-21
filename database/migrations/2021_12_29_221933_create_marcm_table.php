<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMarcmTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('marcm', function (Blueprint $table) {
            $table->integer('maRCMCcm')->primary();
            $table->integer('maRCMCperNo')->nullable();
            $table->string('maRCMNnovio', 40)->nullable();
            $table->string('maRCMCIno', 15)->nullable();
            $table->string('maRCMLNno', 15)->nullable();
            $table->date('maRCMFNno')->nullable();
            $table->integer('maRCMCperNa')->nullable();
            $table->string('maRCMNnovia', 40)->nullable();
            $table->string('maRCMCIna', 15)->nullable();
            $table->string('maRCMLNna', 15)->nullable();
            $table->date('maRCMFNna')->nullable();
            $table->string('maRCMRciv', 15)->nullable();
            $table->string('maRCMLib', 10)->nullable();
            $table->integer('maRCMPart')->nullable();
            $table->integer('maRCMFolio')->nullable();
            $table->date('maRCMFexp')->nullable();
            $table->date('maRCMFmat')->nullable();
            $table->string('maRCMDmat', 25)->nullable();
            $table->string('maRCMPmat', 25)->nullable();
            $table->string('maRCMLmat', 25)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('marcm');
    }
}
