<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/data.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>
<?php
use Illuminate\Support\Facades\DB;
use App\Models\Mdmie;
use App\Models\Reporte4;

$resu1 = Mdmie::join('macats', 'mdmies.mdMieClas', '=', 'macats.maCatClas')
    ->where('mdmies.mdMieBaja', '=', 0)
    ->where('mdmies.mdMieClas', '!=', 'BAJA')
    ->where('macats.maCatTmie', '<', 4)
    ->select('mdmies.mdMieClas', 'macats.maCatTmie', DB::raw('COUNT(mdmies.mdMieCmie) as cantidad'),'macats.maCatActi')
    ->groupBy('macats.maCatTmie')
    ->groupBy('macats.maCatSexo')
    ->groupBy('mdmies.mdMieClas')
    //->groupBy('macats.maCatNcat')
    ->groupBy('macats.maCatActi')
    ->orderBy('macats.maCatTmie', 'ASC')
    ->orderBy('mdmies.mdMieClas', 'DESC')
    ->get();
    $deleted = DB::table('reporte4s')->delete();

foreach ($resu1 as $key => $value) {
    $macars = new Reporte4();
    $macars->clasif = substr($value->mdMieClas, 0, 2);
    if ($value->maCatActi == 2) {
        $macars->activo = $value->cantidad;
    } elseif($value->maCatActi == 1) {
        $macars->pasivo = $value->cantidad;
    }
    $macars->save();
}

$resu = Reporte4::select('clasif', DB::raw('max(activo) as activo'), DB::raw('max(pasivo) as pasivo'))
    ->groupBy('clasif')
   // ->orderBy('clasif', 'desc')
    ->get();
?>
<figure class="highcharts-figure4">
    <div id="container4"></div>
    <p class="highcharts-description">
        Grafico clasificacion activo pasivo
    </p>

    <table id="datatable4">
        <thead>
            <tr>
                <th></th>
                <th>Activo</th>
                <th>Pasivo</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($resu as $macar)
                <tr>
                    <td>{{ $macar->clasif }}</td>
                    <td>{{ $macar->activo }}</td>
                    <td>{{ $macar->pasivo }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</figure>

<style type="text/css">
    #container4 {
        height: 400px;
    }

    .highcharts-figure4,
    .highcharts-data-table table {
        min-width: 310px;
        max-width: 800px;
        margin: 1em auto;
    }

    #datatable4 {
        font-family: Verdana, sans-serif;
        border-collapse: collapse;
        border: 1px solid #ebebeb;
        margin: 10px auto;
        text-align: center;
        width: 100%;
        max-width: 500px;
    }

    #datatable4 caption {
        padding: 1em 0;
        font-size: 1.2em;
        color: #555;
    }

    #datatable4 th {
        font-weight: 600;
        padding: 0.5em;
    }

    #datatable4 td,
    #datatable4 th,
    #datatable4 caption {
        padding: 0.5em;
    }

    #datatable4 thead tr,
    #datatable4 tr:nth-child(even) {
        background: #f8f8f8;
    }

    #datatable4 tr:hover {
        background: #f1f7ff;
    }

</style>
<script>
    Highcharts.chart('container4', {
        data: {
            table: 'datatable4'
        },
        chart: {
            type: 'column'
        },
        title: {
            text: 'GRAFICO CLASIFICACION'
        },
        yAxis: {
            allowDecimals: false,
            title: {
                text: 'Cantidad'
            }
        },
        tooltip: {
            formatter: function() {
                return '<b>' + this.series.name + '</b><br/>' +
                    this.point.y + ' ' + this.point.name.toLowerCase();
            }
        }
    });
</script>
