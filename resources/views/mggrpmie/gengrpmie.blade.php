@extends('adminlte::page')

@section('title', 'Administrator')

@section('content_header')
    <h1>Generar miembresia de grupos familiares</h1>
@stop

@section('content')



    <div class="content-wrapper">

        <section class="content-header">

            <h1>

                Crear Cotiza

            </h1>

            <ol class="breadcrumb">

                <li><a href="#"><i class="fa fa-dashboard"></i> Inicio</a></li>

                <li class="active">Crear Cotiza</li>

            </ol>

        </section>

        <section class="content">

            <div class="row">

                <!--=====================================
                EL FORMULARIO
                ======================================-->

                <div class="col-lg-5 col-xs-12">

                    <div class="box box-success">

                        <div class="box-header with-border"></div>

                        <form role="form" method="post" class="formularioCotiza">

                            <div class="box-body">

                                <div class="box">

                                    <!--=====================================
                          ENTRADA DEL VENDEDOR
                          ======================================-->

                                    <div class="form-group">

                                        <div class="input-group">

                                            <span class="input-group-addon"><i class="fa fa-user"></i></span>

                                            <input type="text" class="form-control" id="nuevoVendedor"
                                                value="<?php echo $_SESSION['nombre']; ?>" readonly>

                                            <input type="hidden" name="idVendedor" value="<?php echo $_SESSION['id']; ?>">
                                            <input type="hidden" name="idUsuario" value="<?php echo $_SESSION['usuario']; ?>">
                                        </div>

                                    </div>

                                    <!--=====================================
                          ENTRADA DEL CÓDIGO
                          ======================================-->

                                    <div class="form-group">

                                        <div class="input-group">

                                            <span class="input-group-addon"><i class="fa fa-key"></i></span>

                                            <?php

                                            $item = null;
                                            $valor = null;

                                            $Cotiza = ControladorCotiza::ctrMostrarCotiza($item, $valor);

                                            if (!$Cotiza) {
                                                echo '<input type="text" class="form-control" id="nuevaCotiza" name="nuevaCotiza" value="30001" readonly>';
                                            } else {
                                                foreach ($Cotiza as $key => $value) {
                                                }

                                                $codigo = $value['codigo'] + 1;

                                                echo '<input type="text" class="form-control" id="nuevaCotiza" name="nuevaCotiza" value="' . $codigo . '" readonly>';
                                            }

                                            ?>


                                        </div>

                                    </div>

                                    <!--=====================================
                          ENTRADA DEL Cliente
                          ======================================-->

                                    <div class="form-group">

                                        <div class="input-group">

                                            <span class="input-group-addon"><i class="fa fa-users"></i></span>

                                            <select class="form-control" id="seleccionarCliente" name="seleccionarCliente"
                                                required>

                                                <option value="">Seleccionar Cliente</option>

                                                <?php

                                                $item = null;
                                                $valor = null;

                                                $categorias = ControladorClientes::ctrMostrarClientes($item, $valor);

                                                foreach ($categorias as $key => $value) {
                                                    echo '<option value="' . $value['id'] . '">' . $value['nombre'] . '</option>';
                                                }

                                                ?>

                                            </select>

                                            <span class="input-group-addon"><button type="button"
                                                    class="btn btn-default btn-xs" data-toggle="modal"
                                                    data-target="#modalAgregarCliente" data-dismiss="modal">Agregar
                                                    Cliente</button></span>

                                        </div>

                                    </div>

                                    <!-----ingresar local---->
                                    <div class="form-group">

                                        <div class="input-group">

                                            <span class="input-group-addon"><i class="fa fa-users"></i></span>

                                            <select class="form-control" id="seleccionarLocal" name="seleccionarLocal"
                                                required>

                                                <option value="">Seleccionar local</option>

                                                <?php

                                                $item = null;
                                                $valor = null;

                                                $locales = ControladorLocal::ctrMostrarLocal($item, $valor);

                                                foreach ($locales as $key => $value) {
                                                    echo '<option value="' . $value['id'] . '">' . $value['nombre'] . '</option>';
                                                }

                                                ?>

                                            </select>
                                        </div>

                                    </div>
                                    <!-----ingresar almacen---->
                                    <div class="form-group">

                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="fa fa-users"></i></span>

                                            <select class="form-control" id="seleccionarAlmacen" name="seleccionarAlmacen"
                                                required>

                                                <option value="">Seleccionar almacen</option>

                                                <?php

                                                $item = null;
                                                $valor = null;

                                                $almacenes = ControladorAlmacen::ctrMostrarAlmacen($item, $valor);

                                                foreach ($almacenes as $key => $value) {
                                                    echo '<option value="' . $value['id'] . '">' . $value['nombre'] . '</option>';
                                                }

                                                ?>

                                            </select>

                                        </div>

                                    </div>
                                    <div class="form-group">
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="fa fa-porcent">Descuento:</i></span>
                                            <select class="form-control" id="seleccionarDescuento"
                                                name="seleccionarDescuento">
                                                <option value="">Seleccione tipo descuento</option>
                                                <option value="Valor">En importe</option>
                                                <option value="Porcentaje">En porcentaje</option>
                                            </select>

                                        </div>
                                    </div>
                                    <!--=====================================
                          ENTRADA PARA AGREGAR PRODUCTO
                          ======================================-->
                                    <div class="row" style="padding:5px 15px">
                                        <!-- Descripción del producto -->
                                        <div class="col-xs-6"
                                            style="padding-right:0px; background:#3c8dbc;color:white;" align="center">
                                            <label>Producto Descripcion</label>
                                        </div>
                                        <!-- Cantidad del producto -->
                                        <div class="col-xs-3 ingresoCantidad"
                                            style="padding-right:0px; background:#3c8dbc;color:white;" align="center">
                                            <label>Cantidad / Precio</label>
                                        </div>
                                        <!-- Precio del producto -->
                                        <div class="col-xs-3 ingresoPrecio"
                                            style="padding-left:0px; background:#3c8dbc;color:white;" align="center">
                                            <label>Sub total</label>
                                        </div>

                                    </div>
                                    <!----muestra detalle de productos----->
                                    <div class="form-group row nuevoProductoCoti">

                                    </div>

                                    <input type="hidden" id="listaProductosCoti" name="listaProductosCoti">

                                    <!--=====================================
                          BOTÓN PARA AGREGAR PRODUCTO
                          ======================================-->

                                    <button type="button" class="btn btn-default hidden-lg btnAgregarProductoCoti">Agregar
                                        producto</button>

                                    <hr>
                                    <div class="form-row">
                                        <div class="form-group col-md-8" align=right>
                                            <label for="inputEmail4">Importe Total</label>

                                        </div>
                                        <div class="form-group col-md-4">
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="ion ion-social-usd"></i></span>
                                                <input type="text" class="form-control" id="nuevoTotalNeto"
                                                    name="nuevoTotalNeto" total="" placeholder="00000" readonly required>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">

                                        <!--=====================================
                            ENTRADA IMPUESTOS Y TOTAL
                            ======================================-->

                                        <div class="col-xs-12 pull-right">

                                            <table class="table">

                                                <thead>

                                                    <tr>
                                                        <th>Descuento</th>
                                                        <th>Cargos</th>
                                                        <th>Total</th>
                                                    </tr>

                                                </thead>

                                                <tbody>

                                                    <tr>
                                                        <td style="width: 30%">

                                                            <div class="input-group">

                                                                <span class="input-group-addon"><i
                                                                        class="ion ion-social-usd"></i></span>

                                                                <input type="number" class="form-control input-xm" min="0"
                                                                    id="nuevoImpuestoCotiza" name="nuevoImpuestoCotiza"
                                                                    value="0" placeholder="descuento">

                                                                <input type="hidden" name="nuevoPrecioImpuesto"
                                                                    id="nuevoPrecioImpuesto">

                                                                <input type="hidden" name="nuevoPrecioNeto"
                                                                    id="nuevoPrecioNeto">

                                                            </div>

                                                        </td>

                                                        <td style="width: 30%">

                                                            <div class="input-group">

                                                                <span class="input-group-addon"><i
                                                                        class="ion ion-social-usd"></i></span>
                                                                <input type="number" class="form-control input-xm" min="0"
                                                                    id="nuevoCargoCotiza" name="nuevoCargoCotiza" value="0"
                                                                    placeholder="cargos">

                                                                <input type="hidden" name="nuevoPrecioCargo"
                                                                    id="nuevoPrecioCargo">

                                                                <!--input type="hidden" name="nuevoPrecioNeto" id="nuevoPrecioNeto"-->
                                                            </div>

                                                        </td>

                                                        <td style="width: 40%">

                                                            <div class="input-group">

                                                                <span class="input-group-addon"><i
                                                                        class="ion ion-social-usd"></i></span>

                                                                <input type="text" class="form-control input-xm"
                                                                    id="nuevoTotal" name="nuevoTotal" total=""
                                                                    placeholder="00000" readonly required>

                                                                <input type="hidden" name="total" id="total">


                                                            </div>

                                                        </td>

                                                    </tr>

                                                </tbody>

                                            </table>

                                        </div>

                                    </div>

                                    <hr>

                                    <!--=====================================
                          ENTRADA MÉTODO DE PAGO
                          ======================================-->

                                    <div class="form-group row">

                                        <div class="col-xs-6" style="padding-right:0px">

                                            <div class="input-group">

                                                <select class="form-control" id="nuevoMetodoPagoCoti"
                                                    name="nuevoMetodoPagoCoti" required>
                                                    <option value="">Seleccione estado</option>
                                                    <!-- <option value="Valido">Valido</option> -->
                                                    <option value="Pendiente">Pendiente</option>
                                                    <option value="Aceptada">aceptada</option>
                                                    <option value="Anulado">anulado</option>
                                                </select>
                                                <input type="hidden" name="TiempoValido" id="TimpoValido">
                                            </div>

                                        </div>

                                        <div class="col-xs-6" style="padding-left:0px">
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="ion ion-social-usd"></i></span>
                                                <select class="form-control" id="tiempoValides" name="tiempoValides"
                                                    required>
                                                    <option value="">Valides</option>
                                                    <option value="1">1 Dias</option>
                                                    <option value="2">2 Dias</option>
                                                    <option value="3">3 Dias</option>
                                                    <option value="7">7 Dias</option>
                                                    <option value="15">15 Dias</option>
                                                    <option value="30">30 Dias</option>
                                                    <option value="45">45 Dias</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="cajasMetodoPagoC"></div>

                                        <input type="hidden" id="listaMetodoPagoC" name="listaMetodoPagoC">

                                    </div>

                                    <br>

                                </div>

                            </div>

                            <div class="box-footer">

                                <button type="submit" class="btn btn-primary pull-right">Guardar Cotiza</button>

                            </div>

                        </form>

                        <?php

                        $guardarCotiza = new ControladorCotiza();
                        $guardarCotiza->ctrCrearCotiza();

                        ?>

                    </div>

                </div>

                <!--=====================================
                LA TABLA DE PRODUCTOS
                ======================================-->

                <div class="col-lg-7 hidden-md hidden-sm hidden-xs">

                    <div class="box box-warning">

                        <div class="box-header with-border"></div>

                        <div class="box-body">

                            <table class="table table-bordered table-striped dt-responsive tablaCotiza">

                                <thead>

                                    <tr>
                                        <th style="width: 10px">#</th>
                                        <th>Imagen</th>
                                        <th>Código</th>
                                        <th>Descripcion</th>
                                        <th>Pre-venta</th>
                                        <th>Acciones</th>
                                    </tr>

                                </thead>

                            </table>

                        </div>

                    </div>


                </div>

            </div>

        </section>

    </div>

    <form action="/mdper" method="POST">
        @csrf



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
