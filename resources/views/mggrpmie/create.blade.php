@extends('adminlte::page')

@section('title', 'Administrator')

@section('content_header')
    <h1>Crear nueva membresia de grupo familiar</h1>
@stop

@section('content')

    <form action="/mggrpmie" method="POST">
        @csrf
        <div class="mb-3">
            <label for="" class="form-label">Código grupo</label>
            {{-- <input id="mgGrpMieCgrp" name="mgGrpMieCgrp" type="text" class="form-control"> --}}
            <select id="mgGrpMieCgrp" name="mgGrpMieCgrp" class="mgGrpMieCgrp form-control" tabindex="1">
                <option>--Escoja un grupo familiar --</option>
                @foreach ($grupos as $c)
                    <option value="{{ $c['mgGrpId'] }}">{{ $c['mgGrpNomb'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Código de filigresia</label>
            <select name="mgGrpMieCmie" id="mgGrpMieCmie" class="mgGrpMieCmie form-control" tabindex="2">
                <option>--Escoja un nombre de la membresia --</option>
                @foreach ($miembros as $c)
                    <option value="{{ $c['mdMieCmie'] }}">{{ $c['mdMieNmie'] }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="" class="form-label">Tipo de membresia</label>
            <select class="mgGrpMieCargo form-control" name="mgGrpMieCargo" id="mgGrpMieCargo">
                <option>-- Seleccione tipo de membresia --</option>
                @foreach ($cargos as $f)
                    <option value="{{ $f['maCarNom'] }}">{{ $f['maCarNom'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Clasificacion</label>
            <select name="mgGrpMieClas" id="mgGrpMieClas" class="form-control">
                <option>-- Seleccione estado de membresia --</option>
                @foreach ($clasificacion as $clas)
                    <option value="{{ $clas['maTMieNomTM'] }}">{{ $clas['maTMieNomTM'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Nombre</label>
            <input id="mgGrpMieNmie" name="mgGrpMieNmie" type="text" class="form-control">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Direccion</label>
            <input id="mgGrpMieDir" name="mgGrpMieDir" type="text" class="form-control">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Telefono</label>
            <input id="mgGrpMieTelf" name="mgGrpMieTelf" type="text" class="form-control">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Estado Civil</label>
            <select name="mgGrpMieEciv" id="mgGrpMieEciv" class="form-control">
                <option>-- Seleccione el estado civil --</option>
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
            <input id="mgGrpMieFnac" name="mgGrpMieFnac" type="date" class="form-control">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Fecha de Conversion</label>
            <input id="mgGrpMieFconv" name="mgGrpMieFconv" type="date" class="form-control">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Notas:</label>

            <textarea id="mgGrpMieNotas" name="mgGrpMieNotas" class="form-control" aria-label="Notas"></textarea>
        </div>
        <div class="mb-3">

            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" value="" id="mgGrpMieBauAgua" name="mgGrpMieBauAgua">
                <label class="form-check-label" for="mgGrpMieBauAgua">
                    Bautizo en agua
                </label>
            </div>

        </div>
        <div class="mb-3">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="" id="mgGrpMieBauES" name="mgGrpMieBauES">
                <label class="form-check-label" for="mgGrpMieBauES">
                    Bautizo en Espiritu
                </label>
            </div>
        </div>
        <div class="mb-3">

            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="" id="mgGrpMieBaja" name="mgGrpMieBaja">
                <label class="form-check-label" for="mgGrpMieBaja">
                    Baja
                </label>
            </div>

        </div>

        <a href="/mggrpmie" class="btn btn-secondary" tabindex="5">Cancelar</a>
        <button type="submit" class="btn btn-primary" tabindex="4">Guardar</button>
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
            $('.mgGrpMieCmie').select2()
            $('.mgGrpMieCgrp').select2()

            $('#mgGrpMieCmie').on('change', function(e) {
                var id = e.target.value;
                console.log('codigo seleccion depto ', id);
                $.get('{{ url('get_Miembro') }}/' + id, function(data) {
                    // console.log('codigo seleccion depto ', id);
                    console.log('datos del miembro: ', data);

                    // $('#mdLidCcar').empty();
                    $.each(data, function(index, value) {
                        //     $("#mdLidCcar").append('<option value="' + value.maCarCcar + '">' +
                        //         value.maCarNom + '</option>');
                        $('#mgGrpMieNmie').val(value.mdMieNmie);
                        $('#mgGrpMieDir').val(value.mdMieDir);
                        $('#mgGrpMieTelf').val(value.mdMieTelf);
                        $('#mgGrpMieEciv').val(value.mdMieEciv);
                        $('#mgGrpMieFnac').val(value.mdMieFnac);
                        $('#mgGrpMieFconv').val(value.mdMieFConv);
                        $('#mgGrpMieNotas').val(value.mdMieObs);
                        if (value.mdMieLBau != '') {
                            $("#mgGrpMieBauAgua").prop("checked", true);
                        } else {
                            $("#mgGrpMieBauAgua").prop("checked", false);
                        }
                        if (value.mdMieBauES == 1) {
                            $('#mgGrpMieBauES').prop("checked", true);
                        } else {
                            $('#mgGrpMieBauES').prop("checked", false);
                        }

                        if (value.mdMieBaja == 1) {
                            $('#mgGrpMieBaja').prop("checked", true);
                        } else {
                            $('#mgGrpMieBaja').prop("checked", false);
                        }
                    });
                });

            });
        })
    </script>

@stop
