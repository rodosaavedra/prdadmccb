@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Dashboard</h1>
@stop

@section('content')

    <div class=" row">
        @include('dash.cajas-superiores')

    </div>
    <div class="row">
        <div class="col-lg-12 row">

        </div>

        <div class="col-lg-6">
            @include('dash.grafico')
        </div>

        <div class="col-lg-6">
            @include('dash.nvosmie')
        </div>
        <div class="col-lg-12">

            <?php

            echo '<div class="box box-success">

                                                                             <div class="box-header">

                                                                             <h6>Bienvenid@ </h6>

                                                                             </div>

                                                                             </div>';

            ?>

        </div>
    </div>
@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
    <link rel="stylesheet" href="/vendor/adminlte/dist/css/adminlte.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
@stop

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
        < script >
            console.log('Hi!');
    </script>
@stop
