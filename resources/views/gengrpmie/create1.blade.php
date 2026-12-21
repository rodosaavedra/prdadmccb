@extends('adminlte::page')

@section('title', 'Administrator')

@section('content_header')
    <h1>Crear nueva membresia de grupo familiar</h1>
@stop

@section('content')

    <form action="/mdper" method="POST">
        @csrf
        <div class="mb-3">
            <label for="" class="form-label">Código grupo</label>
            <input id="mgGrpMieCgrp" name="mgGrpMieCgrp" type="text" class="form-control">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Código de filigresia</label>
            <input id="mgGrpMieCmie" name="mgGrpMieCmie" type="text" class="form-control">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Nombre</label>
            <input id="mgGrpMieNmie" name="mgGrpMieNmie" type="text" class="form-control">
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
            <label for="" class="form-label">Clasificacion</label>
            <select name="mgGrpMieClas" id="mgGrpMieClas" class="form-control">
                <option>-- Seleccione estado de membresia --</option>
                @foreach ($clasificacion as $clas)
                    <option value="{{ $clas['maTMieNomTM'] }}">{{ $clas['maTMieNomTM'] }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="" class="form-label">Notas:</label>

            <textarea id="mgGrpMieNotas" name="mgGrpMieNotas" class="form-control" aria-label="Notas"></textarea>
        </div>

        <div class="mb-3">

            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" value="" id="mgGrpMieBauAgua">
                <label class="form-check-label" for="mgGrpMieBauAgua">
                    Bautizo en agua
                </label>
            </div>

        </div>
        <div class="mb-3">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="" id="mgGrpMieBauES">
                <label class="form-check-label" for="mgGrpMieBauES">
                    Bautizo en Espiritu
                </label>
            </div>
        </div>
        <div class="mb-3">

            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="" id="mgGrpMieBaja">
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
            $('.mdMieCfam').select2()

            /*
                        $('.mdMieCfam').select2({

                            placeholder: 'Seleccionar familia',

                            ajax: {

                                url: '/ajax_familia',

                                dataType: 'json',

                                delay: 250,

                                processResults: function(data) {

                                    return {

                                        results: $.map(data, function(item) {

                                            return {

                                                text: item.mdFamDfam,

                                                id: item.mdFamCfam

                                            }

                                        })

                                    };

                                },

                                cache: true

                            }

                        }); */

        })
    </script>

@stop
