@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Página Principal
        </h1>
        <ol class="breadcrumb">
            <li><a href="/"><i class="fa fa-dashboard"></i> Principal</a></li>
        </ol>
    </section>
@stop

@section('content')
    <!-- Main content -->
    <section class="content">
        <!-- Small boxes (Stat box) -->
        <div class="row">
            @php
                $modulos = session('modulos');
                $icon = '';
                $controlador = '';
                $titulo = '';
                $color = '';
            @endphp
            @if ($modulos->count() > 0)
                @foreach ($modulos as $modulo)
                    @switch ($modulo->nombre)
                        @case('Logística')
                            @php
                                $icon = 'fa-truck-moving';
                                $controlador = 'logistica.index';
                                $titulo = 'Logística';
                                $color = 'bg-info';
                            @endphp
                        @break

                        @case('Contabilidad')
                            @php
                                $icon = 'fa-chart-pie';
                                $controlador = 'contabilidad.index';
                                $titulo = 'Contabilidad';
                                $color = 'bg-green';
                            @endphp
                        @break;
                        @case('Seguimiento')
                            @php
                                $icon = 'fa-truck-loading';
                                $controlador = 'seguimiento.index';
                                $titulo = 'Seguimiento de Carga';
                                $color = 'bg-yellow';
                            @endphp
                        @break

                        @case('Seguimiento Web')
                            @php
                                $icon = 'fa-truck-loading';
                                $controlador = 'seguimientoweb.index';
                                $titulo = 'Seguimiento Consultas';
                                $color = 'bg-primary';
                            @endphp
                        @break

                        @case('Personal')
                            @php
                                $icon = 'fa-users';
                                $controlador = 'persona.index';
                                $titulo = 'Administración de Personal';
                                $color = 'bg-red';
                            @endphp
                        @break

                        @case('Agencias')
                            @php
                                $icon = 'fa-building';
                                $controlador = 'agencia.index';
                                $titulo = 'Agencias';
                                $color = 'bg-dark';
                            @endphp
                        @break

                        @case('Clientes')
                            @php
                                $icon = 'fa-users';
                                $controlador = 'cliente.index';
                                $titulo = 'Clientes';
                                $color = 'bg-dark';
                            @endphp
                        @break

                        @case('Destinos')
                            @php
                                $icon = 'fa-plane';
                                $controlador = 'destino.index';
                                $titulo = 'Destinos';
                                $color = 'bg-dark';
                            @endphp
                        @break

                        @case('Bancos')
                            @php
                                $icon = 'fa-dollar-sign';
                                $controlador = 'banco.index';
                                $titulo = 'Bancos';
                                $color = 'bg-dark';
                            @endphp
                        @break

                        @case('Cuenta Bancaria')
                            @php
                                $icon = 'fa-credit-card';
                                $controlador = 'cuenta.index';
                                $titulo = 'Cuentas';
                                $color = 'bg-primary';
                            @endphp
                        @break

                        @case('Comprobantes')
                            @php
                                $icon = 'fa-file-invoice-dollar';
                                $controlador = 'comprobante.index';
                                $titulo = 'Comprobantes';
                                $color = 'bg-dark';
                            @endphp
                        @break

                        @case('Orígenes')
                            @php
                                $icon = 'fa-map-marker-alt';
                                $controlador = 'origen.index';
                                $titulo = 'Origenes';
                                $color = 'bg-dark';
                            @endphp
                        @break

                        @case('Proveedores')
                            @php
                                $icon = 'fa-people-carry';
                                $controlador = 'proveedor.index';
                                $titulo = 'Proveedores';
                                $color = 'bg-dark';
                            @endphp
                        @break

                        @case('Usuarios')
                            @php
                                $icon = 'fa-users';
                                $controlador = 'usuario.index';
                                $titulo = 'Usuarios';
                                $color = 'bg-primary';
                            @endphp
                        @break

                        @case('Roles')
                            @php
                                $icon = 'fa-briefcase';
                                $controlador = 'roles.index';
                                $titulo = 'Roles';
                                $color = 'bg-primary';
                            @endphp
                        @break

                        @case('Guia')
                            @php
                                $icon = 'fa-mountain';
                                $controlador = 'guia.index';
                                $titulo = 'Guia';
                                $color = 'bg-primary';
                            @endphp
                        @break
                        @case('LiquidacionCxC')
                        @php
                            $icon = 'fa-mountain';
                            $controlador = 'mcliqcxc.index';
                            $titulo = 'Liquidacion';
                            $color = 'bg-primary';
                        @endphp
                    @break
                    @endswitch
                    @if (
                            $modulo->id_modulo == 1 ||
                            $modulo->id_modulo == 7 ||
                            $modulo->id_modulo == 8 ||
                            $modulo->id_modulo == 9 ||
                            $modulo->id_modulo == 10 ||
                            $modulo->id_modulo == 11 ||
                            $modulo->id_modulo == 12 ||
                            $modulo->id_modulo == 16)
                        <div class="col-lg-3 col-xs-6">
                            <!-- small box -->
                            <div class="small-box {{ $color }}">
                                <div class="inner">
                                    <h3>{{ $modulo->nombre }} </h3>

                                    <p>Módulo de {{ $titulo }} </p>
                                </div>
                                <div class="icon">
                                    <i class="fa {{ $icon }}"></i>
                                </div>
                                <a href="{{ route($controlador) }}" class="small-box-footer">Acceder <i
                                        class="fa fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                    @endif
                @endforeach
            @else
                <h4 class="text-gray">No se encontraron modulos asignados.</h4>
            @endif
            <!-- ./col -->
        </div>
        <!-- /.row -->
    </section>
@stop

@section('css')
@stop

@section('js')

@stop
