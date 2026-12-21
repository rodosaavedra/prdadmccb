<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/export-data.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>

<?php
use Illuminate\Support\Facades\DB;
use App\Models\Mdmie;
use App\Models\Reporte2;
$resu3 = Mdmie::join('macats', 'mdmies.mdMieClas', '=', 'macats.maCatClas')
    ->join('matmies', 'matmies.maTMieCodTM', '=', 'macats.maCatTmie')
    ->where('mdmies.mdMieBaja', '=', 0)
    ->where('mdmies.mdMieClas', '!=', 'BAJA')
    ->select('matmies.maTMieNomTM', DB::raw('COUNT(mdmies.mdMieCmie) as cantidad'), 'macats.maCatTmie')
    ->groupBy('matmies.maTMieNomTM','macats.maCatTmie')
    ->orderBy('macats.maCatTmie', 'ASC')
    ->get();
$deleted = DB::table('reporte2s')->delete();

foreach ($resu3 as $key => $value) {
    $macars = new Reporte2();
    $macars->clasif = $value->maTMieNomTM;
    $macars->activo = $value->cantidad;
    $macars->save();
}

$resupie = Reporte2::select('clasif', 'activo')->get();
?>
<figure class="highcharts-figure">
    <div id="container5"></div>
    <p class="highcharts-description">
    </p>
</figure>

<style type="text/css">
    .highcharts-figure,
    .highcharts-data-table table {
        min-width: 320px;
        max-width: 800px;
        margin: 1em auto;
    }

    .highcharts-data-table table {
        font-family: Verdana, sans-serif;
        border-collapse: collapse;
        border: 1px solid #ebebeb;
        margin: 10px auto;
        text-align: center;
        width: 100%;
        max-width: 500px;
    }

    .highcharts-data-table caption {
        padding: 1em 0;
        font-size: 1.2em;
        color: #555;
    }

    .highcharts-data-table th {
        font-weight: 600;
        padding: 0.5em;
    }

    .highcharts-data-table td,
    .highcharts-data-table th,
    .highcharts-data-table caption {
        padding: 0.5em;
    }

    .highcharts-data-table thead tr,
    .highcharts-data-table tr:nth-child(even) {
        background: #f8f8f8;
    }

    .highcharts-data-table tr:hover {
        background: #f1f7ff;
    }

    input[type="number"] {
        min-width: 50px;
    }

</style>
<script>
    var fecha = new Date();
    var ano = fecha.getFullYear();

    Highcharts.chart('container5', {
        chart: {
            plotBackgroundColor: null,
            plotBorderWidth: null,
            plotShadow: false,
            type: 'pie'
        },
        title: {
            text: 'GRAFICO ESTADISTICO GESTION '+ano
        },
        tooltip: {
            pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
        },
        accessibility: {
            point: {
                valueSuffix: '%'
            }
        },
        plotOptions: {
            pie: {
                allowPointSelect: true,
                cursor: 'pointer',
                dataLabels: {
                    enabled: true,
                    format: '<b>{point.name}</b>: {point.percentage:.1f} %'
                }
            }
        },
        series: [{
            name: 'Brands',
            colorByPoint: true,
            data: [
                <?php
                foreach ($resupie as $key => $value) {
                    echo "{ name: '" . $value->clasif . "', y: " . $value->activo . ' },';
                }
                ?>

            ]
        }]
    });
</script>
