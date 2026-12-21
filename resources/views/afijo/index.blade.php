@extends('adminlte::page')

@section('title', 'Guía | Transportes Ocaña')

@section('content_header')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Guía
            <small>Principal</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('afijo.index') }}"><i class="fa fa-home"></i>Pagina Principal</a></li>
            <li class="ml-2 active">Principal</li>

            {{-- <li><a href="{{route('guia.index')}}"><i class="fa fa-create"></i> Guia Flete</a></li>
        <li class="ml-2 active">Crar Guia Flete</li> --}}
        </ol>

        <div class="row">
            {{-- <div class="col-lg-3 col-6">
            <div class="small-box bg-info" >
              <div class="inner">
                <i class="fas fa-building"></i>
              </div>
              <a href="{{route('empresatransporte.index')}}" class="small-box-footer">Empresa de Transporte  <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div> --}}

            <div class="col-lg-3 col-xs-6">
                <!-- small box -->
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>Gestion </h3>
                        <h3>Activos Fijos</h3>
                        {{-- <p>Módulo de {{ $titulo }} </p> --}}
                    </div>
                    <div class="icon">
                        <i class="fa fa-building"></i>
                    </div>
                    <a href="{{ route('mafactf.index') }}" class="small-box-footer">Acceder <i
                            class="fa fa-arrow-circle-right"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-xs-6">
                <!-- small box -->
                <div class="small-box bg-primary">
                    <div class="inner">
                        <h3>Asignacion </h3>
                        <h3>Activo Fijo</h3>
                        {{-- <p>Módulo de {{ $titulo }} </p> --}}
                    </div>
                    <div class="icon">
                        <i class="fa fa-road"></i>
                    </div>
                    <a href="{{ route('afijo.index') }}" class="small-box-footer">Acceder <i
                            class="fa fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-xs-6">
                <!-- small box -->
                <div class="small-box bg-green">
                    <div class="inner">
                        <h3>Devolucion </h3>
                        <h3>Activo Fijo</h3>
                        {{-- <p>Módulo de {{ $titulo }} </p> --}}
                    </div>
                    <div class="icon">
                        <i class="fa fa-mountain"></i>
                    </div>
                    <a href="{{ route('afijo.index') }}" class="small-box-footer">Acceder <i
                            class="fa fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-xs-6">
                <!-- small box -->
                <div class="small-box bg-red">
                  <div class="inner">
                    <h3>Baja </h3>
                    <h3>Activo Fijo</h3>
                    {{-- <p>Módulo de {{ $titulo }} </p> --}}
                  </div>
                  <div class="icon">
                    <i class="fa fa-mountain"></i>
                  </div>
                  <a href="{{route('afijo.index')}}" class="small-box-footer">Acceder <i class="fa fa-arrow-circle-right"></i></a>
                </div>
              </div>

            <div class="col-lg-3 col-xs-6">
                <!-- small box -->
                <div class="small-box bg-dark">
                    <div class="inner">
                        <h3>Area </h3>
                        <h3>Activo Fijo</h3>
                        {{-- <p>Módulo de {{ $titulo }} </p> --}}
                    </div>
                    <div class="icon">
                        <i class="fa fa-envelope"></i>
                    </div>
                    <a href="{{ route('afijo.index') }}" class="small-box-footer">Acceder <i
                            class="fa fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-xs-6">
                <!-- small box -->
                <div class="small-box bg-dark">
                    <div class="inner">
                        <h3>Tipo </h3>
                        <h3>Activo Fijo</h3>
                        {{-- <p>Módulo de {{ $titulo }} </p> --}}
                    </div>
                    <div class="icon">
                        <i class="fa fa-envelope"></i>
                    </div>
                    <a href="{{ route('afijo.index') }}" class="small-box-footer">Acceder <i
                            class="fa fa-arrow-circle-right"></i></a>
                </div>
            </div>
        </div>
    </section>
@stop

@section('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css" />
@stop

@section('js')

@stop
