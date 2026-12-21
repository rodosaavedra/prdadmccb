@extends('adminlte::page')

@section('title', 'ADMIN')

@section('content_header')
    <h1>Editar filigresia de grupo</h1>
@stop

@section('content')
    <form action="/mggrpmie/{{ $mggrpmie->id }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="" class="form-label">Código</label>
            <input id="id" name="id" type="text" class="form-control" value="{{ $mggrpmie->id}}">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Código grupo</label>
            <input id="mgGrpMieCgrp" name="mgGrpMieCgrp" type="text" class="form-control" value="{{ $mggrpmie->mgGrpMieCgrp}}">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Código de filigresia</label>
            <input id="mgGrpMieCmie" name="mgGrpMieCmie" type="text" class="form-control" value="{{ $mggrpmie->mgGrpMieCmie}}">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Nombre</label>
            <input id="mgGrpMieNmie" name="mgGrpMieNmie" type="text" class="form-control" value="{{ $mggrpmie->mgGrpMieNmie}}">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Cargos</label>
            <select class="mgGrpMieCargo form-control" name="mgGrpMieCargo">
         <option value="{{ $mggrpmie->mgGrpMieCargo}}">{{ $mggrpmie->mgGrpMieCargo}}</option>
            @foreach ($cargos as $f)
                <option value="{{ $f['maCarNom'] }}">{{ $f['maCarNom'] }}</option>
            @endforeach
        </select>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Direccion</label>
            <input id="mgGrpMieDir" name="mgGrpMieDir" type="text" class="form-control" value="{{ $mggrpmie->mgGrpMieDir}}">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Telefono</label>
            <input id="mgGrpMieTelf" name="mgGrpMieTelf" type="text" class="form-control" value="{{ $mggrpmie->mgGrpMieTelf}}">
        </div>

        <div class="mb-3">
            <label for="" class="form-label">Estado Civil</label>
            <select name="mgGrpMieEciv" id="mgGrpMieEciv" class="form-control">
                <option value="{{ $mggrpmie->mgGrpMieEciv}}">{{ $mggrpmie->mgGrpMieEciv}}</option>
                <option value="SOLTERO">SOLTERO</option>
                <option value="SOLTERA">SOLTERA</option>
                <option value="CASADO">CASADO</option>
                <option value="CASADA">CASADA</option>
                <option value="VIUDO">VIUDO</option>
                <option value="VIUDA">VIUDA</option>
                <option value="SEPARADO">SEPARADO</option>
                <option value="DIVORCIADO">DIVORCIADO</option>
                <option value="CONCUBINATO">CONCUBINATO</option>
            </select>
        </div>


        <div class="mb-3">
            <label for="" class="form-label">Fecha de Nacimiento</label>
            <input id="mgGrpMieFnac" name="mgGrpMieFnac" type="date" class="form-control" value="{{ $mggrpmie->mgGrpMieFnac}}">
        </div>

        <div class="mb-3">
            <label for="" class="form-label">Fecha de Conversion</label>
            <input id="mgGrpMieFconv" name="mgGrpMieFconv" type="date" class="form-control" value="{{ $mggrpmie->mgGrpMieFconv}}">
        </div>

        <div class="mb-3">
            <label for="" class="form-label">Clasificacion</label>
            <select name="mgGrpMieClas" id="mgGrpMieClas" class="form-control">
                <option value="{{ $mggrpmie->mgGrpMieClas}}">{{ $mggrpmie->mgGrpMieClas}}</option>
                @foreach ($clasificacion as $clas)
                    <option value="{{ $clas['maTMieNomTM'] }}">{{ $clas['maTMieNomTM'] }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="" class="form-label">Notas:</label>

            <textarea id="mgGrpMieNotas" name="mgGrpMieNotas" class="form-control" aria-label="Notas" value="{{ $mggrpmie->mgGrpMieNotas}}">{{ $mggrpmie->mgGrpMieNotas}}</textarea>
        </div>

        <div class="mb-3">

            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" value="{{ $mggrpmie->mgGrpMieBauAgua}}" <?php echo ($mggrpmie->mgGrpMieBauAgua == 1 ? ' checked' : '')?> id="mgGrpMieBauAgua" name="mgGrpMieBauAgua">
                <label class="form-check-label" for="mgGrpMieBauAgua">
                    Bautizo en agua
                </label>
            </div>

        </div>
        <div class="mb-3">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="{{ $mggrpmie->mgGrpMieBauES}}" <?php echo ($mggrpmie->mgGrpMieBauES == 1 ? ' checked' : '')?> id="mgGrpMieBauES" name="mgGrpMieBauES">
                <label class="form-check-label" for="mgGrpMieBauES">
                    Bautizo en Espiritu
                </label>
            </div>
        </div>
        <div class="mb-3">

            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="{{ $mggrpmie->mgGrpMieBaja}}" <?php echo ($mggrpmie->mgGrpMieBaja == 1 ? ' checked' : '')?> id="mgGrpMieBaja" name="mgGrpMieBaja">
                <label class="form-check-label" for="mgGrpMieBaja">
                    Baja
                </label>
            </div>

        </div>

        <a href="/mggrpmie" class="btn btn-secondary">Cancelar</a>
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
       $('.mdMieCfam').select2()

    })
</script>
@stop
