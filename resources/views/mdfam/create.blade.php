@extends('adminlte::page')

@section('title', 'Administrador')

@section('content_header')
    <h1>Registro de familia</h1>
@stop

@section('content')
<div class="col-lg-5 col-xs-12  dt-responsive ">

    <div class="box box-success">
    <form action="/mdfam" method="POST">
        @csrf
        {{-- <div class="mb-3">
            <label for="" class="form-label">Código</label>
            <input id="mdFamCfam" name="mdFamCfam" type="text" class="form-control" tabindex="1">
        </div> --}}
        <div class="mb-3">
            <label for="" class="form-label">Nombre de la familia</label>
            <input id="mdFamDfam" name="mdFamDfam" type="text" class="form-control" tabindex="2">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Direccion</label>
            <input id="mdFamDir" name="mdFamDir" type="text" class="form-control" tabindex="3">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Telefono</label>
            <input id="mdFamTelf" name="mdFamTelf" type="text" class="form-control" tabindex="4">
        </div>

        <div class="mb-3">
            <label for="" class="form-label">Nombre del padre</label>
            <input id="mdFamPadre" name="mdFamPadre" type="text" class="form-control" tabindex="5">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Nombre de la madre</label>
            <input id="mdFamMadre" name="mdFamMadre" type="text" class="form-control" tabindex="6">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Numero de miembros en la familia</label>
            <input id="mdFamNInt" name="mdFamNInt" type="text" class="form-control" tabindex="7">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Observaciones:</label>

            <textarea id="mdFamNotas" name="mdFamNotas" class="form-control" aria-label="Notas" tabindex="8"></textarea>
        </div>

        <div class="mb-3">

            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="" id="mdFamBaja" tabindex="9">
                <label class="form-check-label" for="mdFamBaja">
                    Baja
                </label>
            </div>

        </div>

        <a href="/mdper" class="btn btn-secondary" tabindex="10">Cancelar</a>
        <button type="submit" class="btn btn-primary" tabindex="11">Guardar</button>
    </form>
    </div>
</div>
<div class="col-lg-7 col-xs-12  dt-responsive ">

    <div class="box box-success">
    </div>
</div>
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
