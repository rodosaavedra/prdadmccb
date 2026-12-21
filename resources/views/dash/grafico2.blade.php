<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/data.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>
<?php
use Illuminate\Support\Facades\DB;
use App\Models\Mdmie;
use App\Models\Reporte1;

$resu4 = Mdmie::join('macats', 'mdmies.mdMieClas', '=', 'macats.maCatClas')
    ->join('matmies', 'matmies.maTMieCodTM', '=', 'macats.maCatTmie')
    ->where('mdmies.mdMieBaja', '=', 0)
    ->where('mdmies.mdMieClas', '!=', 'BAJA')
    ->where('macats.maCatActi', '>', 0)
    ->select('macats.maCatTmie', 'matmies.maTMieNomTM', DB::raw('COUNT(mdmies.mdMieCmie) as cantidad'), 'macats.maCatActi')
    ->groupBy('macats.maCatActi')
    ->groupBy('matmies.maTMieNomTM')
    ->groupBy('macats.maCatTmie')
    ->orderBy('macats.maCatActi', 'DESC')
    ->orderBy('macats.maCatTmie', 'ASC')
    ->get();
    $deleted = DB::table('reporte1s')->delete();

foreach ($resu4 as $key => $value) {
    $macars = new Reporte1();
    $macars->clasif = $value->maTMieNomTM;
    if ($value->maCatActi == 2) {
        $macars->activo = $value->cantidad;
    } else {
        $macars->pasivo = $value->cantidad;
    }
    $macars->save();
}

$resu = Reporte1::select('clasif', DB::raw('max(activo) as activo'), DB::raw('max(pasivo) as pasivo'))
    ->groupBy('clasif')
    ->orderBy('clasif', 'desc')
    ->get();
?>
<figure class="highcharts-figure">
    <div id="container"></div>
    <p class="highcharts-description">
        Grafico resumen clasificacion activo pasivo
    </p>

    <table id="datatable">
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
    #container {
        height: 400px;
    }

    .highcharts-figure,
    .highcharts-data-table table {
        min-width: 310px;
        max-width: 800px;
        margin: 1em auto;
    }

    #datatable {
        font-family: Verdana, sans-serif;
        border-collapse: collapse;
        border: 1px solid #ebebeb;
        margin: 10px auto;
        text-align: center;
        width: 100%;
        max-width: 500px;
    }

    #datatable caption {
        padding: 1em 0;
        font-size: 1.2em;
        color: #555;
    }

    #datatable th {
        font-weight: 600;
        padding: 0.5em;
    }

    #datatable td,
    #datatable th,
    #datatable caption {
        padding: 0.5em;
    }

    #datatable thead tr,
    #datatable tr:nth-child(even) {
        background: #f8f8f8;
    }

    #datatable tr:hover {
        background: #f1f7ff;
    }

</style>
<script>
    Highcharts.chart('container', {
        data: {
            table: 'datatable'
        },
        chart: {
            type: 'column'
        },
        title: {
            text: 'GRAFICO CLASIFICACION ACTIVO/PASIVO'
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
