@extends('adminlte::page')

@section('title', 'Modulos asignados | Transportes Ocaña')

@section('content_header')
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Modulos Asignados
      </h1>
      <ol class="breadcrumb">
        <li><a href="{{route('roles.index')}}"><i class="fa fa-home"></i>&nbsp; Principal</a></li>
        <li class="active ml-2"><a href="{{ route('roles.create') }}">Crear nuevo</a></li>
      </ol>
    </section>
@stop

@section('content')
<div class="row">
  <div class="col-md-6">
    <div class="card card-info">
        <div class="card-header">
            <h3 class="card-title">Modulos Asignados a: <b>{{ !empty($rol) ? $rol->nombre : "nulo" }}</b></h3>
        </div>
        <div class="card-body">
            
            @if($modulos->count()>0)
                <input type="hidden" name="id_rol" value="{{ $rol->id }}">
                @csrf
                <table class="table table-striped table-borderer text-center">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Nombre</th>
                            <th>Registrar</th>
                            <th>Activo</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $cont=1; @endphp
                        @foreach ($modulos as $modulo)
                            <tr>
                                <td>{{ $cont }}</td>
                                <td>{{ $modulo->nombre }}</td>
                                <td>
                                    @if($modulo->is_writer == 1)
                                        <input type="checkbox" name="chk-activo" onchange="cambiarEstadoWriterModuloARol({{$modulo->id}}, {{$modulo->id_modulo}})" checked>
                                    @else
                                        <input type="checkbox" name="chk-activo" onchange="cambiarEstadoWriterModuloARol({{ !empty($modulo->id) ? $modulo->id: 0 }}, {{$modulo->id_modulo}})">
                                    @endif
                                </td>
                                <td>
                                    @if($modulo->state == 1)
                                        <input type="checkbox" name="chk-activo" onchange="cambiarEstadoModuloARol({{$modulo->id}}, {{$modulo->id_modulo}})" checked>
                                    @else
                                        <input type="checkbox" name="chk-activo" onchange="cambiarEstadoModuloARol({{ !empty($modulo->id) ? $modulo->id: 0 }}, {{$modulo->id_modulo}})">
                                    @endif
                                </td>
                            </tr>
                            @php $cont++; @endphp
                        @endforeach
                    </tbody>
                </table><br>
            @else
                <h4 class="text-gray">No se encontraron módulos</h4>
            @endif
        </div>
    </div> 
  </div>
</div>
@endsection

@section('css')
    <style>
        .box {
            position: relative;
            border-radius: 3px;
            background: #ffffff;
            border-top: 3px solid #d2d6de;
            margin-bottom: 20px;
            width: 100%;
            box-shadow: 0 1px 1px rgba(0,0,0,0.1);
        }
        .td-center {
            text-align: center;
        }
    </style>
@stop

@section('js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
    <script src="../../js/funciones.js"></script>
@stop

