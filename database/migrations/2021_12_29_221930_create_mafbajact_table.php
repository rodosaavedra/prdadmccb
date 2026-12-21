<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMafbajactTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mafbajact', function (Blueprint $table) {
            $table->integer('mafBajActId')->primary();
            $table->integer('mafBajActCmie');
            $table->integer('mafBajActIdAF');
            $table->string('mafBajActResp', 50);
            $table->date('mafBajActFecha');
            $table->string('mafBajActMotivo', 100);
            $table->integer('mafBajActCant')->default(1);
            $table->string('mafBajActObser', 100);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mafbajact');
    }
}
