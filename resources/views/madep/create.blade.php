@extends('adminlte::page')

@section('title', 'Administrador')

@section('content_header')
    <h1>CREAR NUEVOS MINISTERIOS/DEPARTAMENTOS/COMISIONES</h1>
@stop

@section('content')

    <form action="/madep" method="POST">
        @csrf
        {{-- <div class="mb-3">
            <label for="" class="form-label">Código</label>
            <input id="maDepCdep" name="maDepCdep" type="text" class="form-control" tabindex="1">
        </div> --}}
        <div class="mb-3">
            <label for="" class="form-label">Nombre</label>
            <input id="maDepNdep" name="maDepNdep" type="text" class="form-control" tabindex="2">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Cantidad</label>
            <input id="maDepCant" name="maDepCant" type="text" class="form-control" tabindex="3">
        </div>

        <div class="mb-3">
            <label for="" class="form-label">Tipo depto/comision</label>
            <select name="maDepTdep" id="maDepTdep" class="form-control" tabindex="4">
                <option>-- ESCOJA UNA OPCION --</option>
                <option value="MINISTERIO">MINISTERIO</option>
                <option value="COMISION">COMISION</option>
                <option value="EDUCACION">EDUCACION</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="" class="form-label">Fecha de inicio</label>
            <input id="maDepFini" name="maDepFini" type="date" class="form-control" tabindex="5">
        </div>

        <div class="mb-3">
            <label for="" class="form-label">Observaciones:</label>

            <textarea id="maDepObs" name="maDepObs" class="form-control" aria-label="Notas"  tabindex="6"></textarea>
        </div>

        <div class="mb-3">

            <div class="form-check form-switch">
                <input class="form-check-input maDepLun" type="checkbox" value="" id="maDepLun" name="maDepLun" tabindex="7">
                <label class="form-check-label" for="maDepLun">
                    Lunes
                </label>
            </div>

        </div>
        <div class="mb-3">
            <div class="form-check">
                <input class="form-check-input maDepMar" type="checkbox" value="" id="maDepMar" name="maDepMar"  tabindex="8">
                <label class="form-check-label" for="maDepMar">
                    Martes
                </label>
            </div>
        </div>
        <div class="mb-3">

            <div class="form-check form-switch">
                <input class="form-check-input maDepMie" type="checkbox" value="" id="maDepMie" name="maDepMie">
                <label class="form-check-label" for="maDepMie">
                    Miercoles
                </label>
            </div>

        </div>
        <div class="mb-3">
            <div class="form-check">
                <input class="form-check-input maDepJue" type="checkbox" value="" id="maDepJue" name="maDepJue">
                <label class="form-check-label" for="maDepJue">
                    Jueves
                </label>
            </div>
        </div>
        <div class="mb-3">

            <div class="form-check form-switch">
                <input class="form-check-input maDepVie" type="checkbox" value="" id="maDepVie" name="maDepVie">
                <label class="form-check-label" for="maDepVie">
                    Viernes
                </label>
            </div>

        </div>
        <div class="mb-3">
            <div class="form-check">
                <input class="form-check-input maDepSab" type="checkbox" value="" id="maDepSab" name="maDepSab">
                <label class="form-check-label" for="maDepSab">
                    Sabado
                </label>
            </div>
        </div>
        <div class="mb-3">

            <div class="form-check form-switch">
                <input class="form-check-input maDepDom" type="checkbox" value="" id="maDepDom" name="maDepDom">
                <label class="form-check-label" for="maDepDom">
                    Domingo
                </label>
            </div>

        </div>
        <div class="mb-3">
            <div class="form-check">
                <input class="form-check-input maDepDiar" type="checkbox" value="" id="maDepDiar" name="maDepDiar">
                <label class="form-check-label" for="maDepDiar">
                    Diario
                </label>
            </div>
        </div>
        <div class="mb-3">
            <div class="form-check">
                <input class="form-check-input maDepedu" type="checkbox" value="" id="maDepedu" name="maDepedu">
                <label class="form-check-label" for="maDepedu">
                    Depto educativo
                </label>
            </div>
        </div>
        <div class="mb-3">

            <div class="form-check">
                <input class="form-check-input maDepbaja" type="checkbox" value="" id="maDepbaja" id="maDepbaja">
                <label class="form-check-label" for="maDepbaja">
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

            $('#maDepLun').change(function() {
                if ($('#maDepLun').is(':checked')) {
                    $('#maDepLun').val("1");
                } else {

                    $('#maDepLun').val("0");
                }
            });
            $('#maDepMar').change(function() {
                if ($('#maDepMar').is(':checked')) {
                    $('#maDepMar').val("1");
                } else {

                    $('#maDepMar').val("0");
                }
            });
            $('#maDepMie').change(function() {
                if ($('#maDepMie').is(':checked')) {
                    $('#maDepMie').val("1");
                } else {
                    $('#maDepMie').val("0");
                }
            });
            $('#maDepJue').change(function() {
                if ($('#maDepJue').is(':checked')) {
                    $('#maDepJue').val("1");
                } else {
                    $('#maDepJue').val("0");
                }
            });
            $('#maDepVie').change(function() {
                if ($('#maDepVie').is(':checked')) {
                    $('#maDepVie').val("1");
                } else {
                    $('#maDepVie').val("0");
                }
            });
            $('#maDepSab').change(function() {
                if ($('#maDepSab').is(':checked')) {
                    $('#maDepSab').val("1");
                } else {
                    $('#maDepSab').val("0");
                }
            });
            $('#maDepDom').change(function() {
                if ($('#maDepDom').is(':checked')) {
                    $('#maDepDom').val("1");
                } else {
                    $('#maDepDom').val("0");
                }
            });
            $('#maDepDiar').change(function() {
                if ($('#maDepDiar').is(':checked')) {
                    $('#maDepDiar').val("1");
                } else {
                    $('#maDepDiar').val("0");
                }
            });
            $('#maDepedu').change(function() {
                if ($('#maDepedu').is(':checked')) {
                    $('#maDepedu').val("1");
                } else {
                    $('#maDepedu').val("0");
                }
            });
            $('#maDepbaja').change(function() {
                if ($('#maDepbaja').is(':checked')) {
                    $('#maDepbaja').val("1");
                } else {
                    $('#maDepbaja').val("0");
                }
            });
            })
    </script>

@stop
