@extends('adminlte::page')

@section('title', 'ADMIN')

@section('content_header')
    <h1>Crear nueva membresia departamento</h1>
@stop

@section('content')

    <form action="/mdmiedep" method="POST">
        @csrf
        <div class="mb-3">
            <label for="" class="form-label">Código depto</label>
            <select id="mdMieDepCdep" name="mdMieDepCdep" class="mdMieDepCdep form-control" tabindex="1">
                <option>--Escoja un departamento --</option>
                @foreach ($deptos as $c)
                    <option value="{{ $c['maDepCdep'] }}">{{ $c['maDepNdep'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Código de filigresia</label>

            <select name="mdMieDepCmie" id="mdMieDepCmie" class="mdMieDepCmie form-control" tabindex="2">
                <option>--Escoja un nombre de la membresia --</option>
                @foreach ($miembros as $c)
                    <option value="{{ $c['mdMieCmie'] }}">{{ $c['mdMieNmie'] }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="" class="form-label">Tipo membresia</label>
            <select name="mdMieDepTmie" id="mdMieDepTmie" class="form-control" tabindex="3">
                <option>-- ESCOJA UNA OPCION --</option>
                <option value="ACTIVO">ACTIVO</option>
                <option value="PASIVO">PASIVO</option>

            </select>
        </div>

        <div class="mb-3">
            <label for="" class="form-label">Notas:</label>

            <textarea id="mdMieDepNotas" name="mdMieDepNotas" class="form-control" aria-label="Notas" tabindex="4"></textarea>
        </div>


        <div class="mb-3">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="" id="mdMieDepBaja" name="mdMieDepBaja" tabindex="5">
                <label class="form-check-label" for="mdMieDepBaja">
                    Baja
                </label>
            </div>
        </div>

        <a href="/mdmiedep" class="btn btn-secondary" tabindex="6">Cancelar</a>
        <button type="submit" class="btn btn-primary" tabindex="7">Guardar</button>
    </form>
@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
    {{-- <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" /> --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />



@stop

@section('js')

    {{-- <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script> --}}
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    {{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script> --}}
    <script type="text/javascript">
       $(document).ready(function() {
           $('.mdMieDepCdep').select2()
           $('.mdMieDepCmie').select2()

        })
    </script>

@stop
