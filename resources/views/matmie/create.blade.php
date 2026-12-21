@extends('adminlte::page')

@section('title', 'CRUD con Laravel 8')

@section('content_header')
    <h1>Crear tipo de membresia</h1>
@stop

@section('content')

    <form action="/matmie" method="POST">
        @csrf
        <div class="mb-3">
            <label for="" class="form-label">Código</label>
            <input id="maTMieCodTM" name="maTMieCodTM" type="text" class="form-control" tabindex="1">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Nombre</label>
            <input id="maTMieNomTM" name="maTMieNomTM" type="text" class="form-control" tabindex="2">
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
