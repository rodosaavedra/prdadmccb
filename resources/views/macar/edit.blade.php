@extends('adminlte::page')

@section('title', 'Administrador')

@section('content_header')
    <h1>Editar cargos</h1>
@stop

@section('content')
    <form action="/macar/{{ $macar->maCarCcar }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="" class="form-label">Codigo de cargo</label>
            <input id="maCarCcar" name="maCarCcar" type="text" class="form-control" tabindex="2" value="{{ $macar->maCarCcar }}">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Departamento</label>
            <select id="maCarCdep" name="maCarCdep" class="maCarCdep form-control" tabindex="1">
                <option value="{{ $macar->maCarCdep }}">{{ $macar->depto }}</option>
                @foreach ($deptos as $c)
                    <option value="{{ $c['maDepCdep'] }}">{{ $c['maDepNdep'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Nombre de cargo</label>
            <input id="maCarNom" name="maCarNom" type="text" class="form-control" tabindex="2" value="{{ $macar->maCarNom }}">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Descripcion de cargo</label>
            <input id="maCarDesc" name="maCarDesc" type="text" class="form-control" tabindex="3" value="{{ $macar->maCarDesc }}">
        </div>

        <div class="mb-3">
            <label for="" class="form-label">Tipos de lideres</label>
            <select id="maCarAct" name="maCarAct" class="maCarAct form-control" tabindex="4">
                <option value="{{ $macar->maCarAct }}">{{ $macar->tlideres}}</option>
                @foreach ($tlideres as $l)
                    <option value="{{ $l['maTlidCod'] }}">{{ $l['maTlidNom'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="{{ $macar->maCarBaja }}" <?php echo ($macar->maCarBaja == 1 ? ' checked' : '')?> id="maCarBaja" name="maCarBaja" tabindex="5">
                <label class="form-check-label" for="maCarBaja">
                    Baja
                </label>
            </div>
        </div>

        <a href="/macar" class="btn btn-secondary">Cancelar</a>
        <button type="submit" class="btn btn-primary">Guardar</button>
    </form>
@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $('.maCarCdep').select2()
       // $('.mdMieDepCmie').select2()

     })
 </script>
@stop
