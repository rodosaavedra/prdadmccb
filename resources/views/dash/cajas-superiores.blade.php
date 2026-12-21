<?php
use App\Models\Mdmie;
use App\Models\Mggrp;
use App\Models\Mdfam;
use App\Models\Mdlid;
use App\Models\Apgestion;
$gestions = Apgestion::where('apgestions.estado', '=', 1)->first();
$gestion = $gestions->id;
$totalCategorias = Mdmie::where('mdmies.mdMieBaja', '=', 0)->where('mdmies.mdMieClas', '!=','BAJA')->count();
$ventas = Mggrp::where('mggrps.mgGrpStatus', '=', 1)->count();
$totalClientes = Mdfam::where('mdfams.mdFamBaja', '=', 0)->count();
$totalProductos = Mdlid::where('mdlids.mdLidActi', '=', 1)
    ->where('mdlids.mdLidGst', '=', $gestion)
    ->distinct('mdlids.mdLidCmie')
    ->count();
/***totalizar cantidades de mebresia por seleccion***/
?>
<div class="col-lg-3 col-xs-6">

    <div class="small-box bg-info">

        <div class="inner">

            <h3><?php echo number_format($ventas); ?></h3>

            <p>Grupos familiares</p>

        </div>

        <div class="icon">

            <i class="ion ion-social-usd"></i>

        </div>

        <a href="mggrp" class="small-box-footer">

            Más info <i class="fa fa-arrow-circle-right"></i>

        </a>

    </div>

</div>

<div class="col-lg-3 col-xs-6">

    <div class="small-box bg-green">

        <div class="inner">

            <h3><?php echo number_format($totalCategorias); ?></h3>

            <p>Membresia general</p>

        </div>

        <div class="icon">

            <i class="ion ion-clipboard"></i>

        </div>

        <a href="mdmie" class="small-box-footer">

            Más info <i class="fa fa-arrow-circle-right"></i>

        </a>

    </div>

</div>

<div class="col-lg-3 col-xs-6">

    <div class="small-box bg-yellow">

        <div class="inner">

            <h3><?php echo number_format($totalClientes); ?></h3>

            <p>Familias congregadas</p>

        </div>

        <div class="icon">

            <i class="ion ion-person-add"></i>

        </div>

        <a href="mdfam" class="small-box-footer">

            Más info <i class="fa fa-arrow-circle-right"></i>

        </a>

    </div>

</div>

<div class="col-lg-3 col-xs-6">

    <div class="small-box bg-red">

        <div class="inner">

            <h3><?php echo number_format($totalProductos); ?></h3>

            <p>Lideres</p>

        </div>

        <div class="icon">

            <i class="ion ion-ios-cart"></i>

        </div>

        <a href="mdlid" class="small-box-footer">

            Más info <i class="fa fa-arrow-circle-right"></i>

        </a>

    </div>

</div>
