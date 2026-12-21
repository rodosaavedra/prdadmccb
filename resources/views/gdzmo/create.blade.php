@extends('adminlte::page')

@section('title', 'CRUD con Laravel 8')

@section('content_header')
    <h1>Generar diezmeras</h1>
@stop

@section('content')

    <form action="{{ route('diezmo.store') }}" method="post" id="add_purchase_form" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="_token" value="{{ csrf_token() }}">
        <!-- Contenido del formulario -->
        <div class="box box-solid"><!--box start-->
            <div class="box-body">
                <div class="row">
                    <div class="col-sm-2">
                        <div class="form-group">
                            <select name="gestion" id="gestion" class="form-control">
                                @foreach ($gestion as $g)
                                <option value="{{ $g->id }}">
                                    {{ $g->id }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="form-group">
                            <input type="text" name="nro_dzmo" class="form-control mousetrap"
                             id="nro_dzmo" placeholder="" autofocus>
                        </div>
                    </div>
                    <div class="col-sm-6 col-sm-offset-2">
                        <div class="form-group">
                            <div class="input-group">
                                {{-- <input type="text" name="membresia" class="form-control mousetrap"
                                    id="membresia" id_mie="0" placeholder="" autofocus> --}}
                                    <select class="mdMieCmie form-control" name="mdMieCmie" id="mdMieCmie">
                                        <option>--Escoja un nombre y apellido --</option>
                                        @foreach ($mbros as $f)
                                            <option value="{{ $f['nro_dzmo'] }}">{{ $f['mdMieNmie'] }}</option>
                                        @endforeach
                                    </select>
                                <div class="input-group-append" data-target="#reservationdatetime">
                                    <div class="input-group-text remitente"><i class="fa fa-search"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @php
                    $hide_tax = '';
                    if (session()->get('business.enable_inline_tax') == 0) {
                        $hide_tax = 'hide';
                    }
                @endphp
                <div class="row">
                    <div class="col-sm-6">
                        <div class="table-responsive">
                            <table class="table text-center table-condensed table-bordered table-th-green table-striped"
                                id="purchase_entry_table">
                                <thead>
                                    <tr style="background-color: rgba(38,104,127,1); color: #FFF;">
                                        <th>#</th>
                                        <th>Nombre</th>
                                        {{-- <th>Mes corresp.</th> --}}
                                        <th>Nro diezmra.</th>
                                        <th>Agregar</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                        <hr />
                        <input type="hidden" id="row_count" value="0">
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-7 pos_product_div" style="min-height: 0">
                        <input type="hidden" name="sell_price_tax" id="sell_price_tax" value="{{-- $business_details->sell_price_tax --}}">
                        <!-- Keeps count of r rows -->
                        <input type="hidden" id="product_row_count" value="0">
                        @php
                            $hide_tax = '';
                            if (session()->get('business.enable_inline_tax') == 0) {
                                $hide_tax = 'hide';
                            }
                        @endphp
                        <h2 style="display: none;">Detalle de diezmos agregados</h2>
                        <input type="hidden" name="tabla-data" id="tabla-data-input" value="">
                        <div class="table-responsive">
                            <table class="table table-condensed table-bordered table-striped table-responsive"
                                id="pos_table" style="display: none;">
                                <thead>
                                    <tr>
                                        <th>Nro</th>
                                        <th>Nombre</th>
                                        <th>Nro Diezmera</th>
                                        <th><i class="fa fa-trash" aria-hidden="true"></i></th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-condensed table-bordered table-striped" style="display: none;">
                                <tr>
                                    <td>
                                        <div class="pull-right"><b>Total : </b>
                                            <span class="price_total">0</span>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div><!--box end-->

        <div class="box box-solid"><!--box start-->

            <div class="box-body payment_row">

                <hr>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="pull-right"><strong>total a pagar:</strong> <span id="payment_due">0.00</span>
                        </div>
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-sm-12">
                        <button type="button" id="submit_purchase_form"
                            class="btn btn-primary pull-right btn-flat">Guardar</button>
                    </div>
                </div>
            </div>
        </div>

    </form>

@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
    <!-- Agrega SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
@stop

@section('js')

    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    {{-- <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script> --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-3-typeahead/4.0.2/bootstrap3-typeahead.min.js"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    {{-- <script src="../../js/funciones.js"></script> --}}
    <script>
        // $("#Fecha").datepicker("setDate", "0");
        // $("textarea[name=Observaciones]").text('SEGURO DE LAS MERCANCIAS POR CUENTA Y CARGO DEL IMPORTADOR SIN ULTERIOR RESPONSABILIDAD PARA LA EMPRESA DE TRANSPORTE.');
        $(document).ready(function() {
            var _token = $("input[name=_token]").val();
            autocompletarMdmie("membresia");

            function autocompletarMdmie(nombre) {

                $("input[name=" + nombre + "]").autocomplete({
                    source: function(request, response) {
                        $.ajax({
                            type: 'POST',
                            url: "{{ route('gdzmo.autocompletar') }}",
                            dataType: 'json',
                            data: {
                                term: request.term,
                                _token: _token
                            },

                        }).done(function(data) {
                            response(data);
                            $("#membresia").attr("id_mie", data.codigo);
                        });
                    },
                    minLength: 2,
                    // select: function(event, ui) {

                    //     // $("#membresia").attr("id_mie", ui.item.codigo);
                    //     // console.log("respuesta 01:".ui.item.codigo);
                    // }
                });
            }

            $("div.remitente").click(function() {
                obtieneDatos();
            });

            function obtieneDatos() {
                var mes = $("#gestion").val();
                var id = $("#mdMieCmie").val();
                console.log(mes + ' ' + id)

                var _token = $("input[name=_token]").val();
                var urlDomain = window.location.pathname == '/gdzmo/create' ? '../gdzmo/obtenernro' :
                    '../../gdzmo/obtenernro'; // '../proveedor/obtener'

                $.ajax({
                    type: "post",
                    url: urlDomain,
                    data: {
                        _token: _token,
                        id: id,
                        mes: mes
                    },
                }).done(function(res) {
                    var resultado = JSON.parse(res);
                    var $resultadosContainer = $("#resultadosContainer");
                    // Si hay resultados, muestra la tabla y oculta el mensaje
                    if (resultado.length > 0) {
                        $("#noResultadosMessage").hide();
                        $('h3').show();
                        $("#purchase_entry_table").show();
                    } else { // Si no hay resultados, muestra el mensaje y oculta la tabla
                        $('h3').hide();
                        $("#purchase_entry_table").hide();
                        $("#noResultadosMessage").show();
                    }
                    // Limpia la tabla de resultados existentes
                    $("#purchase_entry_table tbody").empty();
                    // Itera sobre los resultados y agrega filas a la tabla
                    resultado.forEach(function(item) {
                        $("#purchase_entry_table tbody").append(
                            "<tr>" +
                            "<td>" + item.mdMieCmie + "</td>" +
                            "<td>" + item.mdMieNmie + "</td>" +

                            "<td><input type='' class='form-control nrodzmo' style='width: 100px;' required id='" +
                            item.mdMieCmie + "' name='nrodzmo' placeholder='Nro diezmera'></td>" +
                            "<td><a href='#' class='adicionar-btn'><i class='fas fa-plus'></i></a></td>" +
                            "</tr>"
                        );
                    });
                });
            }

            $(document).on('click', '.adicionar-btn', function() {
                event.preventDefault();
                console.log('click en adicionar');
                var $selectedRow = $(this).closest('tr');
                var datos = collectDataFromFleteGuias($selectedRow);
                console.log("datos de respuesta:", datos);

                if (datos.length === 0) {
                    $('#pos_table').empty(); // Vacía la tabla si no hay resultados
                    alert('Guía no encontrada');
                } else {
                    //console.log('Resultado: ' + datos.$row);
                    $('h2').show();
                    $("#pos_table").show();
                    updateResultsTable2(datos); // Llena la tabla con los resultados obtenidos
                }
                $(this).prop('disabled', true);
            });

            function collectDataFromFleteGuias($row) {
                //var data = [];
                var row = {};
                row.id_mie = $row.find('td:eq(0)').text();
                row.nombre = $row.find('td:eq(1)').text();
                row.nrodzmo = $row.find('td:eq(2) input').value();

                return row;
            }

            function updateResultsTable2(data) {
                var tableBody = $('#pos_table tbody');

                // Recorremos los datos y agregamos cada fila a la tabla

                var row = '<tr>' +
                    '<td>' + (data.id_mie || '') + '</td>' +
                    '<td>' + (data.nombre || '') + '</td>' +
                    '<td>' + (data.nrodzmo || '') + '</td>' +
                    '</tr>';
                // Agregamos la nueva fila al final de la tabla
                tableBody.append(row);

            }
            $(document).on('click', '.eliminar-btn', function() {
                if (confirm("¿Estás seguro de que deseas eliminar esta fila?")) {
                    $(this).closest('tr').remove();
                }
            });



            // Captura los datos de la tabla y los guarda en un campo oculto
            $('#formularioLiqCxc').submit(function() {
                var tableData = [];
                var columnNames = [];

                // Obtén los nombres de columna desde los encabezados <th>
                $('#pos_table thead th').each(function() {
                    columnNames.push($(this).text().trim());
                });

                $('#pos_table tbody tr').each(function() {
                    var rowData = {};
                    $(this).find('td').each(function(index) {
                        var columnName = columnNames[index];
                        var cellData = $(this).text().trim();
                        rowData[columnName] = cellData;
                    });
                    tableData.push(rowData);
                });

                // Convierte los datos de la tabla en una cadena JSON y asigna al campo oculto
                //   $('#tabla-data-input').val(JSON.stringify(tableData));
                // Convierte los datos de la tabla en una cadena JSON y asigna al campo oculto
                var jsonString = JSON.stringify(tableData);
                jsonString = jsonString.replace(/\\n+/g, ""); // Eliminar líneas vacías
                $('#tabla-data-input').val(jsonString);
            });


            $(".pos_table tbody").on("change", "input.nuevoImporte", function() {

                console.log("desde ingresar importe a pagar");

                var anticipo = $(".nuevoAnticipo").val();
                //var precioFinal = $(this).val(); // * precio.attr("precioReal");
                console.log("saldo anterior", $(".nuevoSaldo").val());
                var nuevoSaldo = Number($(".nuevoSaldo").val()) - Number($(this)
              .val()); //saldo anterior - nvoanticipo

                $(this).attr("nuevoSaldo", nuevoSaldo);
                var nvoTotalAnt = Number(anticipo) + Number($(this).val());
                //precio.val(precioFinal);
                $(this).attr("nvoAnticipo", nvoTotalAnt);

                if (Number($(this).val()) > Number($(".nuevoSaldo").val())) {

                    /*=============================================
                    SI LA CANTIDAD ES SUPERIOR AL STOCK REGRESAR VALORES INICIALES
                    =============================================*/

                    $(this).val(0);

                    $(this).attr("nuevoSaldo", $(this).val());

                    var nvoTotalAnt = Number($(this).attr("nvoAnticipo")) - Number($(this).val());
                    // var precioFinal = $(this).val();
                    $(this).attr("nvoAnticipo", nvoTotalAnt);
                    // precio.val(precioFinal);

                    sumarTotalPreciosLiqcxc();

                    swal({
                        title: "El importe supera la deuda",
                        text: "¡El saldo no debe ser mayor a  " + $(this).attr("saldo"),
                        type: "error",
                        confirmButtonText: "¡Cerrar!"
                    });

                    return;

                }


                // SUMAR TOTAL DE PRECIOS

                sumarTotalPreciosLiqcxc()

                // // AGREGAR IMPUESTO

                //agregarImpuestoLiqcxc()

                // // AGRUPAR PRODUCTOS EN FORMATO JSON

                //listarLiqcxc()

            })

        });
            function sumarTotalPreciosLiqcxc() {

                var precioItem = $(".nuevoImporte");
                console.log(precioItem);
                var arraySumaPrecio = [];

                for (var i = 0; i < precioItem.length; i++) {

                    arraySumaPrecio.push(Number($(precioItem[i]).val()));

                }

                function sumaArrayPrecios(total, numero) {

                    return total + numero;

                }

                var sumaTotalPrecio = arraySumaPrecio.reduce(sumaArrayPrecios);
                console.log("suma total: ", sumaTotalPrecio);
                //  $("#nuevoTotalLiqcxp").val(sumaTotalPrecio);
                $("#Monto").val(sumaTotalPrecio);
                //  $("#nuevoTotalLiqcxp").attr("total", sumaTotalPrecio);
                var total = $(".nuevoTotalLiqcxp");
                console.log(total);
            }

            $("#Fecha").datepicker("setDate", "0");

            cambiaTipoPago();

            function cambiaTipoPago() {
                $("[name=TipoPago]").change(function() {
                    if ($("[name=TipoPago] option:selected").val() == 2) {
                        $("[name=NumeroBanco]").prop('disabled', false);
                        $("[name=NombreBanco]").prop('disabled', false);
                    } else {
                        $("[name=NumeroBanco]").val("").prop('disabled', true);
                        $("[name=NombreBanco]").val("").prop('disabled', true);
                    }
                });
            }

            cambiaTipoComprobante();

            function cambiaTipoComprobante() {
                $("[name=TipoComprobante]").change(function() {
                    if ($("[name=TipoComprobante] option:selected").val() == 2) {
                        $("[name=RecicbiDe]").val("C.C. BONDAD.");
                    } else {
                        $("[name=RecicbiDe]").val("");
                    }
                });
            }


    </script>
@stop
