<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMrmatTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mrmat', function (Blueprint $table) {
            $table->integer('mrMatCmat')->primary();
            $table->integer('mrMatCcn');
            $table->integer('mrMatCperNo');
            $table->string('mrMatNnovio', 80)->nullable();
            $table->string('mrMatLnNo', 25)->nullable();
            $table->dateTime('mrMatFnNo')->nullable();
            $table->integer('mrMatCperNa');
            $table->string('mrMatNnovia', 80)->nullable();
            $table->string('mrMatLnNa', 25)->nullable();
            $table->dateTime('mrMatFnNa')->nullable();
            $table->string('mrMatIgle', 50)->nullable();
            $table->string('mrMatRIgl', 15)->nullable();
            $table->string('mrMatLIgl', 25)->nullable();
            $table->string('mrMatPtor', 60)->nullable();
            $table->string('mrMatRPtr', 15)->nullable();
            $table->dateTime('mrMatFmat')->nullable();
            $table->string('mrMatLcd', 15)->nullable();
            $table->string('mrMatLcp', 25)->nullable();
            $table->string('mrMatLcl', 25)->nullable();
            $table->dateTime('mrMatFcert')->nullable();
            $table->string('mrMatDCna', 25)->nullable();
            $table->string('mrMatPCna', 25)->nullable();
            $table->string('mrMatLCna', 25)->nullable();
            $table->longText('mrMatNotas')->nullable();
            $table->string('mrMatCIno', 15)->nullable();
            $table->string('mrMatCIna', 15)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mrmat');
    }
}
