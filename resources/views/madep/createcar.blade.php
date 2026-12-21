@extends('adminlte::page')

@section('title', 'Administrador')

@section('content_header')
    <h1>Crear nuevos cargos</h1>
@stop

@section('content')

    <form action="{{ route('madep.storecar') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="" class="form-label">Departamento</label>
            <select id="maCarCdep" name="maCarCdep" class="maCarCdep form-control" tabindex="1">
                <option>-- Escoja un departamento/ministerio/comision --</option>
                @foreach ($deptos as $c)
                    <option value="{{ $c['maDepCdep'] }}">{{ $c['maDepNdep'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Nombre de cargo</label>
            <input id="maCarNom" name="maCarNom" type="text" class="form-control" tabindex="2">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Descripcion de cargo</label>
            <input id="maCarDesc" name="maCarDesc" type="text" class="form-control" tabindex="3">
        </div>

        <div class="mb-3">
            <label for="" class="form-label">Tipos de lideres</label>
            <select id="maCarAct" name="maCarAct" class="maCarAct form-control" tabindex="4">
                <option>--Escoja un tipos de lideres --</option>
                @foreach ($tlideres as $l)
                    <option value="{{ $l['maTlidCod'] }}">{{ $l['maTlidNom'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="" id="maCarBaja" name="maCarBaja" tabindex="5">
                <label class="form-check-label" for="maCarBaja">
                    Baja
                </label>
            </div>
        </div>

        <a href="/madep/{{ $fam->maDepCdep }}/edit" class="btn btn-secondary" tabindex="21">Cancelar</a>
        <button type="submit" class="btn btn-primary" tabindex="7">Guardar</button>
    </form>
@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if (session('created') == 'ok')
    <script>
        Swal.fire(
            'Creado!',
            'Registro de Departamento/Ministerio/Comisiones correctamente...!',
            'success'
        )
    </script>
@endif
<script type="text/javascript">
    $(document).ready(function() {
        $('.maCarCdep').select2()
       // $('.mdMieDepCmie').select2()

     })
 </script>
@stop
