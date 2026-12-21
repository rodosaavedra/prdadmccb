<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReporte1View extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        /*  Schema::create('reporte1_view', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        }); */
        DB::statement("CREATE VIEW reporte1 AS
        SELECT macats.macattmie,matmies.matmienomtm,maCats.maCatacti,count(mdmies.mdmiecmie) as activo,

        0 as pasivo FROM (mdMies
                    INNER JOIN maCats ON mdMies.mdMieClas = macats.maCatClas)
                  INNER JOIN maTmies ON maTmies.maTmiecodtm = maCats.maCatTmie

             WHERE mdMies.mdMieBaja = 0
             AND maCats.maCatacti = 2

             group by macats.macattmie
                 UNION
                 SELECT macats.macattmie,matmies.matmienomtm,maCats.maCatacti,0 as activo,count(mdmies.mdmiecmie) as pasivo FROM (mdMies
                    INNER JOIN maCats ON mdMies.mdMieClas = macats.maCatClas)
                  INNER JOIN maTmies ON maTmies.maTmiecodtm = maCats.maCatTmie

             WHERE mdMies.mdMieBaja = 0
             AND maCats.maCatacti = 1
             group by macats.macattmie");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //Schema::dropIfExists('reporte1_view');

        DB::statement("DROP VIEW Reporte1");
    }

}
