@extends('adminlte::page')

@section('title', 'Administrator')

@section('content_header')
    <h1>Reporte Listado de Lideres</h1>
@stop

@section('content')

    <div class="row">

        <div class="col col-lg-12">

            <div class="box">

                <div class="box-header with-border"></div>

                <form action="/miexcate" method="post">
                    <meta name="_token" content="{!! csrf_token() !!}" />

                    <div class="box-body">

                        <div class="box">

                            <div class="mb-3">

                                <div class="input-group mb-3">

                                    <span class="input-group-text"><i class="fa fa-users"></i></span>

                                    <select class="form-select" id="seleccionarTipo" name="seleccionarTipo" required>

                                        <option value="TODOS">SELECCIONAR DEPTOS/MINISTERIO/COMISION</option>

                                        @foreach ($deptos as $f)
                                            <option value="{{ $f['maDepCdep'] }}">{{ $f['maDepNdep'] }}</option>
                                        @endforeach

                                    </select>
                                </div>

                            </div>
                            <div class="mb-3">
                                <label for="" class="form-label">Gestion</label>
                                <select class="gestion form-control" name="gestion" id="gestion">
                                    <option>-- Escoja gestion activa --</option>
                                    @foreach ($gestion as $g)
                                        <option value="{{ $g['id'] }}">{{ $g['id'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <div class="input-group mb-3">
                                    <span class="input-group-text"><i class="fa fa-users"></i></span>
                                    <select class="form-select" id="seleccionarOpc" name="seleccionarOpc" required>
                                        <option>SELECCIONAR OPCION</option>
                                        @foreach ($tipolid as $f)
                                            <option value="{{ $f['maTlidCod'] }}">{{ $f['maTlidNom'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input solodepto" type="checkbox" id="solodepto"
                                        name="solodepto">
                                    <label class="form-check-label" for="solodepto">Solo departamentos</label>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="opcion" id="opcion" value="deptos"
                                        checked>
                                    <label class="form-check-label" for="opcion">
                                        organizado por departamentos
                                    </label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="opcion" id="opcion" value="lideres">
                                    <label class="form-check-label" for="opcion">
                                        organizado por lideres
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="box-footer">

                        <a href="#" id="BtnEnviar" name="BtnEnviar" class="btn btn-sm btn-primary">Aceptar</a>
                        <a id='pdf' href="#" name="pdf" class="btn btn-sm btn-success">Imprimir PDF</a>
                        <a href="#" class="btn btn-sm btn-info envio" id="envio" name="envio">Exportar Excel</a>
                    </div>

                </form>

            </div>
            <div class="box">
                <div class="box-header with-border"></div>
                <div class="box-body">
                    <table id="tablaCotiza" class="table table-bordered table-striped dt-responsive mt-4 tablaCotiza"
                        style="width:100%">
                        <thead>
                            <thead class="bg-primary text-white">
                                <th>Codigo</th>
                                <th>Nombre y apellido</th>
                                <th>Deptos/Ministerios</th>
                                <th>Cargo</th>
                                <th>Grupo/Curso</th>
                                </tr>
                            </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
    {{-- <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" /> --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
@stop

@section('js')

    {{-- <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script> --}}
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    {{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script> --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous">
    </script>
    <link href="https://cdn.datatables.net/1.10.12/css/jquery.dataTables.min.css" rel="stylesheet">
    <script src="https://cdn.datatables.net/1.10.12/js/jquery.dataTables.min.js"></script>

    <script type="text/javascript">
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-Token': $('meta[name=_token]').attr('content')
                }
            });

            $('#seleccionarTipo').on('change', function(e) {
                var id = e.target.value;
                $.get('{{ url('get_Cate') }}/' + id, function(data) {
                    console.log('codigo seleccion cate ', id);
                    console.log('respuesta: ', data);
                    $('#seleccionarCategoria').empty();
                    $("#seleccionarCategoria").append('<option value="TODOS">TODOS</option>');
                    $.each(data, function(index, value) {
                        $("#seleccionarCategoria").append('<option value="' + value
                            .maCatClas + '">' +
                            value.maCatNcat + '</option>');
                    });
                });

            });

            $("#BtnEnviar").click(function(e) {
                e.preventDefault();
                var depto = $('#seleccionarTipo').val();
                var gestion = $('#gestion').val();
                var opc = $('#seleccionarOpc').val();
                var solodepto = $('[name=solodepto]:checked').val();
                var orden = $('[name=opcion]:checked').val();
                if (solodepto == undefined) {
                    solodepto = 'off';
                }

                $.ajax({
                    type: "post",
                    url: "rptlistalideres",
                    data: {
                        depto: depto,
                        gestion: gestion,
                        opc: opc,
                        solodepto: solodepto,
                        orden: orden
                    },
                    success: function(response) {
                        //alert("Se ha realizado el POST con exito " + msg);
                        console.log(response);
                        $('#tablaCotiza').DataTable({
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
                                    data: "mdLidClid"
                                },
                                {
                                    data: "mdMieNmie"
                                },
                                {
                                    data: "maDepNdep"
                                },
                                {
                                    data: "maCarNom"
                                },
                                {
                                    data: "mdLidCurGrp"
                                }
                            ]
                        });
                        //$('#a').click();
                        //window.open("/pdfCumple?defecha="+nombre +"&afecha="+nombre2,"_blank");
                    }
                });
            });
            $("#pdf").click(function(e) {
                e.preventDefault();
                var depto = $('#seleccionarTipo').val();
                var gestion = $('#gestion').val();
                var opc = $('#seleccionarOpc').val();
                var solodepto = $('[name=solodepto]:checked').val();
                var orden = $('[name=opcion]:checked').val();
                if (solodepto == undefined) {
                    solodepto = 'off';
                }
                window.open("pdfListalideres?depto=" + depto + "&gestion=" + gestion +
                    "&opc=" + opc + "&solodepto=" + solodepto + "&orden=" + orden, "_blank");
            });
            $("#envio").click(function(e) {
                e.preventDefault();
                var depto = $('#seleccionarTipo').val();
                var gestion = $('#gestion').val();
                var opc = $('#seleccionarOpc').val();
                var solodepto = $('[name=solodepto]:checked').val();
                var orden = $('[name=opcion]:checked').val();
                if (solodepto == undefined) {
                    solodepto = 'off';
                }
                link = "/mdlid/mdlid-export/" + depto + "/" + gestion + "/" + opc + "/" + solodepto + "/" +
                    orden;
                location.href = link;

            });
        })
    </script>

@stop
