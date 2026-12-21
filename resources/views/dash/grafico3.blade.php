<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/data.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>
<?php
use Illuminate\Support\Facades\DB;
use App\Models\Mdmie;
use App\Models\Reporte3;

$resu3 = Mdmie::join('macats', 'mdmies.mdMieClas', '=', 'macats.maCatClas')
    ->join('matmies', 'matmies.maTMieCodTM', '=', 'macats.maCatTmie')
    ->where('mdmies.mdMieBaja', '=', 0)
    ->where('mdmies.mdMieClas', '!=', 'BAJA')
    ->select('matmies.maTMieNomTM', 'macats.maCatSexo', DB::raw('COUNT(mdmies.mdMieCmie) as cantidad'), 'macats.maCatTmie')
    ->groupBy('matmies.maTMieNomTM')
    ->groupBy('macats.maCatTmie')
    ->groupBy('macats.maCatSexo')
    ->orderBy('macats.maCatSexo', 'DESC')->orderBy('macats.maCatTmie', 'ASC')
    ->get();
    $deleted = DB::table('reporte3s')->delete();

foreach ($resu3 as $key => $value) {
    $macars = new Reporte3();
    $macars->clasif = $value->maTMieNomTM;
    if ($value->maCatSexo == 'MASCULINO') {
        $macars->activo = $value->cantidad;
    } else {
        $macars->pasivo = $value->cantidad;
    }
    $macars->save();
}

$resu = Reporte3::select('clasif', DB::raw('max(activo) as activo'), DB::raw('max(pasivo) as pasivo'))
    ->groupBy('clasif')
   // ->orderBy('clasif', 'desc')
    ->get();
?>
<figure class="highcharts-figure3">
    <div id="container3"></div>
    <p class="highcharts-description">
        Grafico resumen por genero
    </p>

    <table id="datatable1">
        <thead>
            <tr>
                <th></th>
                <th>Masculino</th>
                <th>Femenino</th>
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
    #container3 {
        height: 400px;
    }

    .highcharts-figure3,
    .highcharts-data-table table {
        min-width: 310px;
        max-width: 800px;
        margin: 1em auto;
    }

    #datatable1 {
        font-family: Verdana, sans-serif;
        border-collapse: collapse;
        border: 1px solid #ebebeb;
        margin: 10px auto;
        text-align: center;
        width: 100%;
        max-width: 500px;
    }

    #datatable1 caption {
        padding: 1em 0;
        font-size: 1.2em;
        color: #555;
    }

    #datatable1 th {
        font-weight: 600;
        padding: 0.5em;
    }

    #datatable1 td,
    #datatable1 th,
    #datatable1 caption {
        padding: 0.5em;
    }

    #datatable1 thead tr,
    #datatable1 tr:nth-child(even) {
        background: #f8f8f8;
    }

    #datatable1 tr:hover {
        background: #f1f7ff;
    }

</style>
<script>
    Highcharts.chart('container3', {
        data: {
            table: 'datatable1'
        },
        chart: {
            type: 'column'
        },
        title: {
            text: 'GRAFICO CLASIFICACION POR GENERO'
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
