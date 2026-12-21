<?php
use Illuminate\Support\Facades\DB;
$macars = DB::table('mdrepomie')->get();
use App\Models\Mdmie;
//$productos = Mdmie::orderBy('mdmies.mdMieCmie', 'desc')->get();
//echo("<script>console.log('datos dlle de ventas: ".json_encode($productos)."');</script>");

$resu1 = Mdmie::join('macats', 'mdmies.mdMieClas', '=', 'macats.maCatClas')
    ->where('mdmies.mdMieBaja', '=', 0)
    ->where('mdmies.mdMieClas', '!=', 'BAJA')
    ->select('mdmies.mdMieClas', 'macats.maCatNcat', DB::raw('COUNT(mdmies.mdMieCmie) as cantidad'),'macats.maCatTmie')
    ->groupBy('mdmies.mdMieClas')
    ->groupBy('macats.maCatNcat')
    ->groupBy('macats.maCatTmie')
    ->orderBy('macats.maCatTmie', 'ASC')
    ->orderBy('mdmies.mdMieClas', 'DESC')
    ->get();

$resu2 = Mdmie::join('macats', 'mdmies.mdMieClas', '=', 'macats.maCatClas')
    ->join('matmies', 'matmies.maTMieCodTM', '=', 'macats.maCatTmie')
    ->where('mdmies.mdMieBaja', '=', 0)
    ->where('mdmies.mdMieClas', '!=', 'BAJA')
    ->select('matmies.maTMieNomTM', 'macats.maCatSexo', DB::raw('COUNT(mdmies.mdMieCmie) as cantidad'), 'macats.maCatTmie')
    ->groupBy('matmies.maTMieNomTM')
    ->groupBy('macats.maCatTmie')
    ->groupBy('macats.maCatSexo')
    ->orderBy('macats.maCatSexo', 'DESC')->orderBy('macats.maCatTmie', 'ASC')
    ->get();

$resu3 = Mdmie::join('macats', 'mdmies.mdMieClas', '=', 'macats.maCatClas')
    ->join('matmies', 'matmies.maTMieCodTM', '=', 'macats.maCatTmie')
    ->where('mdmies.mdMieBaja', '=', 0)
    ->where('mdmies.mdMieClas', '!=', 'BAJA')
    ->select('matmies.maTMieNomTM', DB::raw('COUNT(mdmies.mdMieCmie) as cantidad'), 'macats.maCatTmie')
    ->groupBy('matmies.maTMieNomTM')
    ->groupBy('macats.maCatTmie')
    ->orderBy('macats.maCatTmie', 'ASC')
    ->get();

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

$totalActivo = Mdmie::join('macats', 'mdmies.mdMieClas', '=', 'macats.maCatClas')
    ->join('matmies', 'matmies.maTMieCodTM', '=', 'macats.maCatTmie')
    ->where('mdmies.mdMieBaja', '=', 0)
    ->where('macats.maCatActi', '=', 2)
    ->count();
$totalPasivo = Mdmie::join('macats', 'mdmies.mdMieClas', '=', 'macats.maCatClas')
    ->join('matmies', 'matmies.maTMieCodTM', '=', 'macats.maCatTmie')
    ->where('mdmies.mdMieBaja', '=', 0)
    ->where('macats.maCatActi', '=', 1)
    ->count();
$totalvaron = Mdmie::join('macats', 'mdmies.mdMieClas', '=', 'macats.maCatClas')
    ->join('matmies', 'matmies.maTMieCodTM', '=', 'macats.maCatTmie')
    ->where('mdmies.mdMieBaja', '=', 0)
    ->where('mdmies.mdMieClas', '!=', 'BAJA')
    ->where('macats.maCatSexo', '=', 'MASCULINO')
    ->count();
$totalmujer = Mdmie::join('macats', 'mdmies.mdMieClas', '=', 'macats.maCatClas')
    ->join('matmies', 'matmies.maTMieCodTM', '=', 'macats.maCatTmie')
    ->where('mdmies.mdMieBaja', '=', 0)
    ->where('mdmies.mdMieClas', '!=', 'BAJA')
    ->where('macats.maCatSexo', '=', 'FEMENINO')
    ->count();
$totalmdmie = Mdmie::join('macats', 'mdmies.mdMieClas', '=', 'macats.maCatClas')
    ->join('matmies', 'matmies.maTMieCodTM', '=', 'macats.maCatTmie')
    ->where('mdmies.mdMieBaja', '=', 0)
    ->where('mdmies.mdMieClas', '!=', 'BAJA')
    ->count();



?>

<ul class="nav nav-tabs flex flex-col md:flex-row flex-wrap list-none border-b-0 pl-0 mb-4" id="tabs-tabFill"
    role="tablist">
    <li class="nav-item flex-auto text-center" role="presentation">
        <a href="#tabs-homeFill"
            class="
    nav-link
    w-full
    block
    font-medium
    text-xs
    leading-tight
    uppercase
    border-x-0 border-t-0 border-b-2 border-transparent
    px-6
    py-3
    my-2
    hover:border-transparent hover:bg-gray-100
    focus:border-transparent
    active
  "
            id="tabs-home-tabFill" data-bs-toggle="pill" data-bs-target="#tabs-homeFill" role="tab"
            aria-controls="tabs-homeFill" aria-selected="true">Resum. general</a>
    </li>
    <li class="nav-item flex-auto text-center" role="presentation">
        <a href="#tabs-profileFill"
            class="
    nav-link
    w-full
    block
    font-medium
    text-xs
    leading-tight
    uppercase
    border-x-0 border-t-0 border-b-2 border-transparent
    px-6
    py-3
    my-2
    hover:border-transparent hover:bg-gray-100
    focus:border-transparent
  "
            id="tabs-profile-tabFill" data-bs-toggle="pill" data-bs-target="#tabs-profileFill" role="tab"
            aria-controls="tabs-profileFill" aria-selected="false">Resum. categoria</a>
    </li>
    <li class="nav-item flex-auto text-center" role="presentation">
        <a href="#tabs-messagesFill"
            class="
    nav-link
    w-full
    block
    font-medium
    text-xs
    leading-tight
    uppercase
    border-x-0 border-t-0 border-b-2 border-transparent
    px-6
    py-3
    my-2
    hover:border-transparent hover:bg-gray-100
    focus:border-transparent
  "
            id="tabs-messages-tabFill" data-bs-toggle="pill" data-bs-target="#tabs-messagesFill" role="tab"
            aria-controls="tabs-messagesFill" aria-selected="false">Resum. por sexo</a>
    </li>
    <li class="nav-item flex-auto text-center" role="presentation">
        <a href="#tabs-othersFill"
            class="
      nav-link
      w-full
      block
      font-medium
      text-xs
      leading-tight
      uppercase
      border-x-0 border-t-0 border-b-2 border-transparent
      px-6
      py-3
      my-2
      hover:border-transparent hover:bg-gray-100
      focus:border-transparent
    "
            id="tabs-others-tabFill" data-bs-toggle="pill" data-bs-target="#tabs-othersFill" role="tab"
            aria-controls="tabs-othersFill" aria-selected="false">Resum. detalle</a>
    </li>
</ul>
<div class="tab-content" id="tabs-tabContentFill">
    <div class="tab-pane fade show active" id="tabs-homeFill" role="tabpanel" aria-labelledby="tabs-home-tabFill">
        <div class="box box-primary">

            <div class="box-body">

                <ul>

                    <table id="macar" class="table table-striped table-bordered shadow-lg mt-4" style="width:100%">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th scope="col">Clasificacion</th>
                                <th scope="col">Status</th>
                                <th scope="col">Cantidad</th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($resu4 as $m)
                                <tr>
                                    <td>{{ $m->maTMieNomTM }}</td>
                                    <td>{{ $m->maCatActi == 2 ? 'ACTIVOS' : 'PASIVOS' }}</td>
                                    <td>{{ $m->cantidad }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </ul>

            </div>
            <div class="row" style="padding: 5mm 20mm">
                <div class="col-lg-6 col-xs-6">
                    <h5>Total Activos <span class="badge rounded-pill bg-success"><?php echo number_format($totalActivo); ?></span></h5>
                </div>
                <div class="col-lg-6 col-xs-6">
                    <h5>Total Pasivos <span class="badge rounded-pill bg-warning"><?php echo number_format($totalPasivo); ?></span></h5>
                </div>

            </div>
            <div class="box-footer text-center">

                <a href="mdmie" class="uppercase">Ver toda la membresia</a>

            </div>

        </div>
    </div>
    <div class="tab-pane fade" id="tabs-profileFill" role="tabpanel" aria-labelledby="tabs-profile-tabFill">
        <div class="box box-primary">

            <div class="box-body">

                <ul>

                    <table id="macar" class="table table-striped table-bordered shadow-lg mt-4" style="width:100%">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th scope="col">Sigla</th>
                                <th scope="col">Clasificacion</th>
                                <th scope="col">Cantidad</th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($resu3 as $m)
                                <tr>
                                    <td>{{ $m->maCatTmie }}</td>
                                    <td>{{ $m->maTMieNomTM }}</td>
                                    <td>{{ $m->cantidad }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </ul>

            </div>
            <div class="col-lg-6 col-xs-6">
                <h5>Total Membresia <span class="badge rounded-pill bg-primary"><?php echo number_format($totalmdmie); ?></span></h5>
            </div>
            <div class="box-footer text-center">

                <a href="mdmie" class="uppercase">Ver toda la membresia</a>

            </div>

        </div>
    </div>
    <div class="tab-pane fade" id="tabs-messagesFill" role="tabpanel" aria-labelledby="tabs-profile-tabFill">
        <div class="box box-primary">

            <div class="box-body">

                <ul>

                    <table id="macar" class="table table-striped table-bordered shadow-lg mt-4" style="width:100%">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th scope="col">Clasificacion</th>
                                <th scope="col">Sexo</th>
                                <th scope="col">Cantidad</th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($resu2 as $m)
                                <tr>
                                    <td>{{ $m->maTMieNomTM }}</td>
                                    <td>{{ $m->maCatSexo }}</td>
                                    <td>{{ $m->cantidad }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </ul>

            </div>
            <div class="row" style="padding: 5mm 20mm">
                <div class="col-lg-6 col-xs-6">
                    <h5>Total Varones <span class="badge rounded-pill bg-primary"><?php echo number_format($totalvaron); ?></span></h5>
                </div>
                <div class="col-lg-6 col-xs-6">
                    <h5>Total Mujeres <span class="badge rounded-pill bg-secondary"><?php echo number_format($totalmujer); ?></span></h5>
                </div>

            </div>
            <div class="box-footer text-center">

                <a href="mdmie" class="uppercase">Ver toda la membresia</a>

            </div>

        </div>
    </div>
    <div class="tab-pane fade" id="tabs-othersFill" role="tabpanel" aria-labelledby="tabs-profile-tabFill">
        <div class="box box-primary">

            <div class="box-body">

                <ul>

                    <table id="macar" class="table table-striped table-bordered shadow-lg mt-4" style="width:100%">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th scope="col">Sigla</th>
                                <th scope="col">Clasificacion</th>
                                <th scope="col">Cantidad</th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($resu1 as $m)
                                <tr>
                                    <td>{{ $m->mdMieClas }}</td>
                                    <td>{{ $m->maCatNcat }}</td>
                                    <td>{{ $m->cantidad }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </ul>

            </div>

            <div class="box-footer text-center">

                <a href="mdmie" class="uppercase">Ver toda la membresia</a>

            </div>

        </div>
    </div>
</div>
