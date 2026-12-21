@extends('adminlte::page')

@section('title', 'CRUD con Laravel 8')

@section('content_header')
    <h1>Registro de diezmos</h1>
@stop

@section('content')

    <form action="{{ route('diezmo.store') }}" method="post" id="formularioLiqCxc" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="_token" value="{{ csrf_token() }}">
        <!-- Contenido del formulario -->
        <div class="box box-solid"><!--box start-->
            <div class="box-body">
                <div class="row">
                    <div class="col-sm-3">
                        <div class="form-group">
                            <select name="mes" id="mes" class="form-control">
                                @for ($i = 1; $i <= 12; $i++)
                                    <option value="{{ $i }}">
                                        {{ __('messages.months.' . date('F', mktime(0, 0, 0, $i, 1))) }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-7">
                        <div class="form-group">
                            <div class="input-group">
                                {{--   <input type="text" name="search_product" class="form-control mousetrap"
                                    id="search_product" nro_dzmo="0" placeholder="" autofocus> --}}
                                <select name="mdMieCmie" id="mdMieCmie" class="mdMieCmie form-control" tabindex="1">
                                    <option>--Escoja un nombre de la membresia --</option>
                                    @foreach ($mbros as $c)
                                        <option value="{{ $c['nro_dzmo'] }}">{{ $c['mdMieNmie'] }}</option>
                                    @endforeach
                                </select>
                                {{-- <div class="input-group-append" data-target="#reservationdatetime">
                                    <div class="input-group-text remitente"><i class="fa fa-search"></i></div>
                                </div> --}}
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="form-group">
                            <div class="input-group">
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
                    <div class="col-sm-12">
                        <div class="table-responsive">
                            <table class="table text-center table-condensed table-bordered table-th-green table-striped"
                                id="purchase_entry_table">
                                <thead>
                                    <tr style="background-color: rgba(38,104,127,1); color: #FFF;">
                                        <th>#</th>
                                        <th>Nombre</th>
                                        {{-- <th>Mes corresp.</th> --}}
                                        <th>1</th>
                                        <th>2</th>
                                        <th>3</th>
                                        <th>4</th>
                                        <th>5</th>
                                        <th>Total</th>
                                        <th>Nro domingo</th>
                                        <th>Importe</th>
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
                                        {{-- <th>Mes corresp.</th> --}}
                                        <th>1</th>
                                        <th>2</th>
                                        <th>3</th>
                                        <th>4</th>
                                        <th>5</th>
                                        <th>Total</th>
                                        <th>Nro domingo</th>
                                        <th>Importe</th>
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
                    <div class="col-sm-5">
                        <div class="card card-info">

                            <ul class="nav nav-tabs" id="myTab1" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="home-tab1" data-toggle="tab" href="#home1"
                                        role="tab" aria-controls="home" aria-selected="true">Totales</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="profile-tab1" data-toggle="tab" href="#profile1" role="tab"
                                        aria-controls="profile" aria-selected="false">Notas</a>
                                </li>

                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane active" id="home1" role="tabpanel" aria-labelledby="home-tab">
                                    <br>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-sm-12">

                                                <div class="form-group">
                                                    <div class="row">
                                                        <div class="col-md-8">
                                                            <label for="Monto">Monto</label>
                                                            <input type="text" id="Monto" name="Monto"
                                                                class="form-control" value="{{ old('Monto') }}"
                                                                autocomplete="off">
                                                            @error('Monto')
                                                                <small style="color:#FF0000">*{{ $message }}</small>
                                                            @enderror
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label for="IdMoneda">Moneda</label>
                                                            <select name="IdMoneda" class="form-control select2"
                                                                style="width: 100%;">
                                                                <option value="0">Seleccione una opción</option>
                                                                @foreach ($monedas as $moneda)
                                                                    @if (old('IdMoneda') == $moneda['id'])
                                                                        <option value="{{ old('IdMoneda') }}" selected>
                                                                            {{ $moneda['Moneda'] }}</option>
                                                                    @else
                                                                        <option value="{{ $moneda['id'] }}">
                                                                            {{ $moneda['Moneda'] }}
                                                                        </option>
                                                                    @endif
                                                                @endforeach
                                                            </select>
                                                            @error('IdMoneda1')
                                                                <small style="color:#FF0000">*{{ $message }}</small>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label for="TipoPago">Tipo de Pago</label>
                                                    <select name="TipoPago" class="form-control select2"
                                                        style="width: 100%;">
                                                        <option value="0">Seleccione una opción</option>
                                                        <option value="1">EFECTIVO</option>
                                                        <option value="2">CHEQUE</option>
                                                        <option value="3">TRANSACCION</option>
                                                        <option value="4">DEPOSITO</option>
                                                    </select>
                                                    @error('TipoPago')
                                                        <small style="color:#FF0000">*{{ $message }}</small>
                                                    @enderror
                                                </div>
                                                <div class="form-group">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <label for="NumeroBanco">Cheque N°</label>
                                                            <input type="text" name="NumeroBanco" class="form-control"
                                                                value="{{ old('NumeroBanco') }}" autocomplete="off"
                                                                disabled>
                                                            @error('NumeroBanco')
                                                                <small style="color:#FF0000">*{{ $message }}</small>
                                                            @enderror
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label for="NombreBanco">Banco</label>
                                                            <input type="text" name="NombreBanco" class="form-control"
                                                                value="{{ old('NombreBanco') }}" disabled>
                                                            @error('NombreBanco')
                                                                <small style="color:#FF0000">*{{ $message }}</small>
                                                            @enderror
                                                        </div>
                                                    </div>


                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="tab-pane" id="profile1" role="tabpanel" aria-labelledby="profile-tab">
                                    <br>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <div class="row">
                                                        <div class="offset-md-7"></div>
                                                        <div class="mt-1 col-md-1">
                                                            <label>N°</label>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <input type="text" name="NumeroComprobante"
                                                                class="form-control" value="">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <label for="TipoComprobante">Tipo de Liquidación CxC</label>
                                                            <select name="TipoComprobante" class="form-control select2"
                                                                style="width: 100%;" readlonly>
                                                                <option value="0">Seleccione una opción</option>
                                                                @if (old('TipoComprobante') == 1)
                                                                    <option value="1" selected>INGRESO</option>
                                                                    <option value="2">EGRESO</option>
                                                                @elseif(old('TipoComprobante') == 2)
                                                                    <option value="1">INGRESO</option>
                                                                    <option value="2" selected>EGRESO</option>
                                                                @else
                                                                    <option value="1"selected>INGRESO</option>
                                                                    <option value="2">EGRESO</option>
                                                                @endif
                                                            </select>
                                                            @error('TipoComprobante')
                                                                <small style="color:#FF0000">*{{ $message }}</small>
                                                            @enderror
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label for="Fecha">Fecha</label>
                                                            <div class="input-group date" id="reservationdatetime"
                                                                data-target-input="nearest">
                                                                <input type="text" name="Fecha" id="Fecha"
                                                                    class="form-control datetimepicker-input"
                                                                    data-target="#reservationdatetime"
                                                                    value="{{ old('Fecha') }}" autocomplete="off">
                                                                <div class="input-group-append actualizaFecha"
                                                                    data-target="#reservationdatetime"
                                                                    data-toggle="datetimepicker">
                                                                    <div class="input-group-text"><i
                                                                            class="fa fa-calendar"></i>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            @error('Fecha')
                                                                <small style="color:#FF0000">*{{ $message }}</small>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="RecicbiDe">Recibido de</label>
                                                        <input type="text" name="RecibiDe" id="RecibiDe"
                                                            class="form-control" value="{{ old('RecicbiDe') }}"
                                                            autocomplete="off">
                                                        @error('RecicbiDe')
                                                            <small style="color:#FF0000">*{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="PorConceptoDe">Por concepto de</label>
                                                        <input type="text" id="PorConceptoDe" name="PorConceptoDe"
                                                            class="form-control" value="{{ old('PorConceptoDe') }}"
                                                            autocomplete="off">
                                                        @error('PorConceptoDe')
                                                            <small style="color:#FF0000">*{{ $message }}</small>
                                                        @enderror
                                                    </div>

                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                </div>

                            </div>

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
                        <button type="submit" class="btn btn-primary pull-right btn-flat">Guardar</button>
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
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@stop

@section('js')

    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-3-typeahead/4.0.2/bootstrap3-typeahead.min.js"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    {{-- <script src="../../js/funciones.js"></script> --}}
    <script>
        // $("#Fecha").datepicker("setDate", "0");
        // $("textarea[name=Observaciones]").text('SEGURO DE LAS MERCANCIAS POR CUENTA Y CARGO DEL IMPORTADOR SIN ULTERIOR RESPONSABILIDAD PARA LA EMPRESA DE TRANSPORTE.');
        $(document).ready(function() {
            var _token = $("input[name=_token]").val();
            $('.mdMieCmie').select2()

            /* $("input[name=ProvedorRemitente]").autocomplete({
                 source: function(request, response) {
                     $.ajax({
                         type: 'POST',
                         url: "{{ route('mdmie.autocompletar') }}",
                         dataType: 'json',
                         data: {
                             term: request.term, _token: _token
                         },
                     }).done(function(data){
                         response(data);
                     });
                 }
             });*/

            autocompletarMdmie("search_product");
            // autocompletarMdmie("MdmieConsignatario")
            // autocompletarMdmie("MdmieNotificar")
            // autocompletarAgencia("AgenciaInstrFormalidadAduana")

            function autocompletarMdmie(nombre) {

                $("input[name=" + nombre + "]").autocomplete({
                    source: function(request, response) {
                        $.ajax({
                            type: 'POST',
                            url: "{{ route('mdmie.autocompletar') }}",
                            dataType: 'json',
                            data: {
                                term: request.term,
                                _token: _token
                            },

                        }).done(function(data) {
                            response(data);
                        });
                    },
                    minLength: 2,
                    select: function(event, ui) {
                        // Puedes manejar la selección aquí si es necesario
                        // Por ejemplo, puedes asignar el valor a otro campo
                        // $("input[name=" + nombre + "]").val(ui.item.value);
                        $("#search_product").attr("nro_dzmo", ui.item.nro_dzmo);
                        console.log(ui.item.nro_dzmo);


                    }
                });
            }

            $("div.remitente").click(function() {
                obtieneDatos();
            });

            function obtieneDatos() {
                var mes = $("#mes").val();
                //var id = $("#search_product").attr("nro_dzmo");
                var id = $("#mdMieCmie").val();
                console.log(mes + ' ' + id)

                var _token = $("input[name=_token]").val();
                var urlDomain = window.location.pathname == '/diezmo/create' ? '../diezmo/obtenernro' :
                    '../../diezmo/obtenernro'; // '../proveedor/obtener'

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
                            "<td>" + item.nro_dzmo + "</td>" +
                            "<td>" + item.mdMieNmie + "</td>" +
                            // "<td>" + item.mes + "</td>" +
                            "<td>" + item.pri + "</td>" +
                            "<td>" + item.sec + "</td>" +
                            "<td>" + item.ter + "</td>" +
                            "<td>" + item.cua + "</td>" +
                            "<td>" + item.qui + "</td>" +
                            "<td>" + item.total + "</td>" +
                            "<td> <select class='form-control' name='nrodom'>" +
                            "<option value=''>- SELECCIONE -</option>" +
                            "<option value='1'>1er</option>" +
                            "<option value='2'>2do</option>" +
                            "<option value='3'>3er</option>" +
                            "<option value='4'>4to</option>" +
                            "<option value='5'>5to</option>" +
                            "</select></td>" +
                            "<td><input type='' class='form-control nuevoImporte' style='width: 100px;' required id='" +
                            item.mdMieCmie +
                            "' name='nuevoImporte' placeholder='Importe ...'></td>" +
                            "<td><a href='#' class='adicionar-btn'><i class='fas fa-plus'></i></a></td>" +
                            "</tr>"
                        );
                    });
                });
            }

            $(document).on('click', '.adicionar-btn', function() {
                event.preventDefault();
                console.log('click en adicioar');
                var $selectedRow = $(this).closest('tr');
                var datos = collectDataFromFleteGuias($selectedRow);
                console.log("datos de respuesta:", datos);
                /*  if (confirm("¿Estás seguro de que deseas eliminar esta fila?")) {
                     $(this).closest('tr').remove();
                    } */
                //data = $.getJSON(datos);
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
                row.nro_dzmo = $row.find('td:eq(0)').text();
                row.nombre = $row.find('td:eq(1)').text();
                //row.mes = $row.find('td:eq(2)').text();
                row.pri = $row.find('td:eq(2)').text();
                row.sec = $row.find('td:eq(3)').text();
                row.ter = $row.find('td:eq(4)').text();
                row.cua = $row.find('td:eq(5)').text();
                row.qui = $row.find('td:eq(6)').text();
                row.total = $row.find('td:eq(7)').text();
                row.nrodom = $row.find('td:eq(8) select option:selected').text();
                row.cantidad = $row.find('td:eq(9) input').val();
                var val = $row.find('td:eq(8) select option:selected').text();
                console.log(val)
                switch (val) {
                    case '1er':
                        row.pri = $row.find('td:eq(9) input').val();
                        break;
                    case '2do':
                        row.sec = $row.find('td:eq(9) input').val();
                        break;
                    case '3er':
                        row.ter = $row.find('td:eq(9) input').val();
                        break;
                    case '4to':
                        row.cua = $row.find('td:eq(9) input').val();
                        break;
                    case '5to':
                        row.qui = $row.find('td:eq(9) input').val();
                        break;
                }
                var total = parseFloat($row.find('td:eq(7)').text()) || 0;
                var importe = parseFloat($row.find('td:eq(9) input').val()) || 0;
                row.total = total + importe;
                return row;
            }

            function updateResultsTable2(data) {
                var tableBody = $('#pos_table tbody');

                // Recorremos los datos y agregamos cada fila a la tabla

                var row = '<tr>' +
                    '<td>' + (data.nro_dzmo || '') + '</td>' +
                    '<td>' + (data.nombre || '') + '</td>' +
                    // '<td>' + (data.mes || '') + '</td>' +
                    '<td>' + (data.pri || '') + '</td>' +
                    '<td>' + (data.sec || '') + '</td>' +
                    '<td>' + (data.ter || '') + '</td>' +
                    '<td>' + (data.cua || '') + '</td>' +
                    '<td>' + (data.qui || '') + '</td>' +
                    '<td>' + (data.total || '') + '</td>' +
                    '<td>' + (data.nrodom || '') + '</td>' +
                    '<td>' + (data.cantidad || '') + '</td>' +
                    '<td><a href="#" class="eliminar-btn"><i class="fas fa-trash"></i></a></td>' +
                    '</tr>';

                // Agregamos la nueva fila al final de la tabla
                tableBody.append(row);

                // Agregamos un evento para eliminar la fila al hacer clic en el ícono de eliminar
                /* $('.eliminar-btn').eq(filaActual).click(function (e) {
                    e.preventDefault();
                    $(this).closest('tr').remove();
                });*/

                //filaActual++; // Incrementamos la variable para mantener un registro de las filas
                // });
            }
            $(document).on('click', '.eliminar-btn', function() {
                if (confirm("¿Estás seguro de que deseas eliminar esta fila?")) {
                    $(this).closest('tr').remove();
                }
            });

            /*
            function autocompletarAgencia(nombre) {
                $("input[name=" + nombre + "]").autocomplete({
                    source: function(request, response) {
                        $.ajax({
                            type: 'POST',
                            url: "{{ route('mdmie.autocompletar') }}",
                            dataType: 'json',
                            data: {
                                term: request.term, _token: _token
                            },
                        }).done(function(data){
                            response(data);
                        });
                    }
                });
            }*/
            /*
            $("input[name=AgenciaInstrFormalidadAduana]").autocomplete({
                source: function(request, response) {
                    $.ajax({
                        type: 'POST',
                        url: "{{ route('mdmie.autocompletar') }}",
                        dataType: 'json',
                        data: {
                            term: request.term, _token: _token
                        },
                    }).done(function(data){
                        response(data);
                    });
                }
            });

            $("[name=isBLGA]").change(function() {
                if($("[name=isBLGA] option:selected").val()==1) {
                    $("[name=CodBL_GA]").prop('disabled', false);
                }
                else {
                    $("[name=CodBL_GA]").val("").prop('disabled', true);
                }
            });*/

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
