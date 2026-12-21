@extends('adminlte::page')

@section('title', 'Admnistrator')

@section('content_header')
    <h1>Reporte membresia de departamentos/ministerios</h1>
@stop

@section('content')

    <form action="" method="post" id="frmA">
        <meta name="_token" content="{!! csrf_token() !!}" />

        <div class="mb-3">
            <label for="" class="form-label">Departamento/Ministerio</label>
            {{-- <input id="mgGrpMieCgrp" name="mgGrpMieCgrp" type="text" class="form-control"> --}}
            <select id="mgGrpMieCgrp" name="mgGrpMieCgrp" class="mgGrpMieCgrp form-control" tabindex="1">
                <option>--Escoja un departamento/ministerio --</option>
                @foreach ($deptos as $c)
                    <option value="{{ $c['maDepCdep'] }}">{{ $c['maDepNdep'] }}</option>
                @endforeach
            </select>
        </div>
        <a href="#" id="BtnEnviar" name="BtnEnviar">Aceptar</a>
        <a id='pdf' href="#" name="pdf" class="btn btn-sm btn-success">Imprimir PDF</a>
        <a href="#" class="btn btn-sm btn-info envio" id="envio" name="envio">Exportar Excel</a>
    </form>

    <table id="tablamiegrp" class="table table-striped table-bordered shadow-lg mt-4 tablamiegrp" style="width:100%">
        <thead class="bg-primary text-white">
            <tr>
                <th scope="col">Nombre</th>
                <th scope="col">Direccion</th>
                <th scope="col">Telefono</th>
                <th scope="col">Fecha Nac.</th>
                <th scope="col">Fecha Conv. </th>
                <th scope="col">Carnet de ident.</th>
                <th scope="col">Estado </th>
                <th scope="col">Glosa</th>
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
                var id = $('#mgGrpMieCgrp').val();
                $.ajax({
                    type: "post",
                    url: "rptlistamd",
                    data: {
                        id: id
                    },
                    success: function(response) {
                        //alert("Se ha realizado el POST con exito " + msg);
                        console.log(response);
                        $('#tablamiegrp').DataTable({
                            destroy: true,
                            data: response,
                            "language": {
                                "lengthMenu": "Mostrar _MENU_ registros por pagina",
                                "zeroRecords": "No se ha encontrado - vacio",
                                "info": "Mostrando la pagina _PAGE_ de _PAGES_",
                                "infoEmpty": "No hay registros",
                                "infoFiltered": "(Filtrado de _MAX_ registros totales)",
                                'search': 'Buscar:',
                                'paginate': {
                                    'next': 'Siguiente',
                                    'previous': 'Anterior'
                                }
                            },
                            columns: [{
                                    data: "mdMieNmie"
                                },
                                {
                                    data: "mdMieDir"
                                },
                                {
                                    data: "mdMieTelf"
                                },
                                {
                                    data: "mdMieFnac"
                                },
                                {
                                    data: "mdMieFConv"
                                },
                                {
                                    data: "mdMieCI"
                                },
                                {
                                    data: "mdMieDepTmie"
                                },
                                {
                                    data: "mdMieDepNotas"
                                }]
                        });

                    }
                });
            });

            $("#pdf").click(function(e) {
                e.preventDefault();
                var id = $('#mgGrpMieCgrp').val();
                window.open("pdfListamd?id=" + id, "_blank");
            });
            $("#envio").click(function(e) {
                e.preventDefault();
                var id = $('#mgGrpMieCgrp').val();
                link ="/mdmiedep/mdmiedep-export/"+id;
                location.href=link;

            });
        });
    </script>

@stop
