@extends('adminlte::page')

@section('title', 'ADMIN')

@section('content_header')
    <h1>Reporte cumpleañeros</h1>
@stop

@section('content')

    <form action="mi_ruta_post" method="post" id="frmA">
        <meta name="_token" content="{!! csrf_token() !!}" />

        <div class="mb-3">
            <label for="" class="form-label">DE FECHA</label>
            <input id="defecha" name="defecha" type="date" class="form-control" tabindex="1">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">A FECHA</label>
            <input id="afecha" name="afecha" type="date" class="form-control" tabindex="2">
        </div>
        <a href="#" id="BtnEnviar" name="BtnEnviar">Aceptar</a>
        {{-- <button id="add_employee_btn" class="btn btn-primary">Ejecutar</button> --}}
    </form>

    <table id="tablacumple" class="table table-striped table-bordered shadow-lg mt-4" style="width:100%">
        <thead class="bg-primary text-white">
            <tr>
                <th scope="col">Codigo</th>
                <th scope="col">Nombre</th>
                <th scope="col">Fecha de Nacimiento</th>
                <th scope="col">Dia de Cumpleaños</th>
            </tr>
        </thead>

    </table>
@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
    {{-- <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" /> --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap5.min.css" rel="stylesheet">
@stop

@section('js')

    {{-- <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script> --}}
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    {{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script> --}}
    <script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap5.min.js"></script>

    <script type="text/javascript">
        $(document).ready(function() {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-Token': $('meta[name=_token]').attr('content')
                }
            });
            $("#BtnEnviar").click(function(e) {
                e.preventDefault();
                var nombre = $('#defecha').val();
                var nombre2 = $('#afecha').val();
                $.ajax({
                    type: "post",
                    url: "mi_ruta_post",
                    data: {
                        nombre: nombre,
                        nombre2: nombre2
                    },
                    success: function(response) {
                        //alert("Se ha realizado el POST con exito " + msg);
                        console.log(response);
                        $('#tablacumple').DataTable({
                            destroy: true,
                            data: response,
                            columns: [{
                                    data: "mdMieCmie"
                                },
                                {
                                    data: "mdMieNmie"
                                },
                                {
                                    data: "mdMieFnac"
                                },
                                {
                                    data: "dia"
                                }
                            ]
                        });

                    }
                });
            });

        });
    </script>

@stop
