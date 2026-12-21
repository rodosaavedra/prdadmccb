@extends('adminlte::page')

@section('title', 'CRUD con Laravel 8')

@section('content_header')
    <h1>Crear nueva membresia</h1>
@stop

@section('content')

    <form action="/mdtlid" method="POST">
        @csrf
        <div class="mb-3">
            <label for="" class="form-label">Código</label>
            <input id="codigo" name="codigo" type="text" class="form-control" tabindex="1">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Nombre</label>
            <input id="mdMieNmie" name="mdMieNmie" type="text" class="form-control" tabindex="2">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Direccion</label>
            <input id="mdMieDir" name="mdMieDir" type="text" class="form-control" tabindex="3">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Telefono</label>
            <input id="mdMieTelf" name="mdMieTelf" type="text" class="form-control" tabindex="3">
        </div>

        <div class="mb-3">
            <label for="" class="form-label">Estado Civil</label>
            <select name="mdMieEciv" id="mdMieEciv" class="form-control" tabindex="4">
                <option>-- ESCOJA UNA OPCION --</option>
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
            <label for="" class="form-label">Carnet de Identidad</label>
            <input id="mdMieCI" name="mdMieCI" type="text" class="form-control" tabindex="5">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Sexo</label>
            <select name="mdMieSexo" id="mdMieSexo" class="form-control" tabindex="6">
                <option>-- ESCOJA UNA OPCION --</option>
                <option value="MASCULINO">MASCULINO</option>
                <option value="FEMENINO">FEMENINO</option>

            </select>
        </div>

        <div class="mb-3">
            <label for="" class="form-label">Fecha de Nacimiento</label>
            <input id="mdMieFnac" name="mdMieFnac" type="date" class="form-control" tabindex="4">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Lugar de Nacimiento</label>
            <input id="mdMieLnac" name="mdMieLnac" type="text" class="form-control" tabindex="5">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Fecha de Conversion</label>
            <input id="mdMieFConv" name="mdMieFConv" type="date" class="form-control" tabindex="6">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Lugar de Conversion</label>
            <input id="mdMieLConv" name="mdMieLConv" type="text" class="form-control" tabindex="6">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Fecha de Bautizo</label>
            <input id="mdMieFBau" name="mdMieFBau" type="date" class="form-control" tabindex="6">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Lugar de Bautizo</label>
            <input id="mdMieLBau" name="mdMieLBau" type="text" class="form-control" tabindex="6">
        </div>

        <div class="mb-3">
            <label for="" class="form-label">Clasificacion</label>
            <select name="mdMieClas" id="mdMieClas" class="form-control">
                <option>--Escoja la clasificacion --</option>
                @foreach ($clasificacion as $clas)
                    <option value="{{ $clas['maCatClas'] }}">{{ $clas['maCatNcat'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Familia</label>
            <select class="mdMieCfam form-control" name="mdMieCfam">
         <option>--Escoja la familia --</option>
            @foreach ($familia as $f)
                <option value="{{ $f['mdFamCfam'] }}">{{ $f['mdFamDfam'] }}</option>
            @endforeach
        </select>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Observaciones:</label>

            <textarea id="mdMieObs" name="mdMieObs" class="form-control" aria-label="Notas"></textarea>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Email</label>
            <input id="mdMieEmail" name="mdMieEmail" type="text" class="form-control" tabindex="6">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Parientes</label>
            <input id="mdMieParen" name="mdMieParen" type="text" class="form-control" tabindex="6">
        </div>
        <div class="mb-3">

            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" value="" id="mdMieHabLen">
                <label class="form-check-label" for="mdMieHabLen">
                    Habla en Lenguas
                </label>
            </div>

        </div>
        <div class="mb-3">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="" id="mdMieBauES">
                <label class="form-check-label" for="mdMieBauES">
                    Bautizo en Espiritu
                </label>
            </div>
        </div>
        <div class="mb-3">

            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="" id="mdMieBaja">
                <label class="form-check-label" for="mdMieBaja">
                    Baja
                </label>
            </div>

        </div>

        <a href="/mdper" class="btn btn-secondary" tabindex="5">Cancelar</a>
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
