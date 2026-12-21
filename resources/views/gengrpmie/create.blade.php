@extends('adminlte::page')

@section('title', 'Administrator')

@section('content_header')
    <h1>Generar miembresia de grupos familiares</h1>
@stop

@section('content')

    <div class="row">

        <div class="col col-lg-5">

            <div class="box">

                <div class="box-header with-border"></div>


                <form action="/miexcate" method="post">
                    <meta name="_token" content="{!! csrf_token() !!}" />

                    <div class="box-body">

                        <div class="box">

                            <div class="mb-3">

                                <div class="input-group mb-3">

                                    <span class="input-group-text"><i class="fa fa-user"></i></span>

                                    <input type="text" class="form-control" id="nuevoVendedor" value="" readonly>

                                    <input type="hidden" name="idVendedor" value="">
                                    <input type="hidden" name="idUsuario" value="">
                                </div>

                            </div>

                            <!-----ingresar local---->
                            <div class="mb-3">

                                <div class="input-group mb-3">

                                    <span class="input-group-text"><i class="fa fa-users"></i></span>

                                    <select class="form-select" id="seleccionarTipo" name="seleccionarTipo" required>

                                        <option value="">SELECCIONAR TIPO DE MEMBRESIA</option>

                                        @foreach ($clasificacion as $f)
                                            <option value="{{ $f['maTMieCodTM'] }}">{{ $f['maTMieNomTM'] }}</option>
                                        @endforeach

                                    </select>
                                </div>

                            </div>
                            <!-----ingresar almacen---->
                            <div class="mb-3">

                                <div class="input-group mb-3">
                                    <span class="input-group-text"><i class="fa fa-users"></i></span>

                                    <select class="form-select" id="seleccionarCategoria" name="seleccionarCategoria"
                                        required>

                                        <option value="">SELECCIONAR CATEGORIA DE MEMBRESIA</option>
                                        @foreach ($categorias as $c)
                                            <option value="{{ $c['maCatClas'] }}">{{ $c['maCatNcat'] }}</option>
                                        @endforeach

                                    </select>

                                </div>

                            </div>

                            <div class="mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch"
                                        id="flexSwitchCheckDefault">
                                    <label class="form-check-label" for="flexSwitchCheckDefault">Activo</label>
                                </div>
                            </div>
                            <div class="row" style="padding:5px 15px">
                                <!-- codigo -->
                                <div class="col-3" style="padding-right:0px; background:#3c8dbc;color:white;"
                                    align="center">
                                    <label>CODIGO</label>
                                </div>
                                <!-- nombre y apellido -->
                                <div class="col-9 ingresoCantidad"
                                    style="padding-right:0px; background:#3c8dbc;color:white;" align="center">
                                    <label>NOMBRE Y APELLIDO</label>
                                </div>

                            </div>
                            <!----muestra detalle de productos----->
                            <div class="mb-3 row nuevoPersonas">

                            </div>

                            <input type="hidden" id="listaPersonas" name="listaPersonas">

                            <hr>
                            <div class="form-row">
                                <div class="mb-3 col-8" align=right>
                                    <label for="inputEmail4">Total membresia</label>

                                </div>
                                <div class="mb-3 col-4">
                                    <div class="input-group mb-3">
                                        <span class="input-group-text"><i class="ion ion-social-usd"></i></span>
                                        <input type="text" class="form-control" id="nuevoTotal" name="nuevoTotal" total=""
                                            placeholder="00000" readonly required>

                                    </div>
                                </div>
                            </div>


                        </div>

                    </div>

                    <div class="box-footer">

                        <a href="/mggrpmie" class="btn btn-secondary" tabindex="5">Cancelar</a>
                        <button type="submit" class="btn btn-primary" tabindex="4">Guardar</button>
                    </div>

                </form>

            </div>

        </div>


        <div class="col col-lg-7">

            <div class="box">

                <div class="box-header with-border"></div>

                <div class="box-body">

                    <table id="tablaCotiza" class="table table-bordered table-striped dt-responsive mt-4 tablaCotiza"
                        style="width:100%">

                        <thead>

                            <tr>
                                <th style="width: 10px">#</th>
                                <th>Imagen</th>
                                <th>Código</th>
                                <th>Nombre y apellido</th>
                                <th>Acciones</th>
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

            $('.mdMieCfam').select2()

            $('#seleccionarTipo').on('change', function(e) {
                var id = e.target.value;
                $.get('{{ url('get_Cate') }}/' + id, function(data) {
                    console.log('codigo seleccion cate ', id);
                    console.log('respuesta: ', data);
                    $('#seleccionarCategoria').empty();
                    $.each(data, function(index, value) {
                        $("#seleccionarCategoria").append('<option value="' + value
                            .maCatClas + '">' +
                            value.maCatNcat + '</option>');
                    });
                });

            });

            $('#seleccionarCategoria').on('change', function(e) {
                var id = $('#seleccionarCategoria').val();
                console.log(id);
                $.get('{{ url('getCatexcate') }}/' + id, function(data) {
                    console.log('codigo seleccion cate ', id);
                    console.log('respuesta: ', data);
                    $('#tablaCotiza').DataTable({
                        destroy: true,
                        data: data,
                        columns: [{
                                data: 'mdMieCPer',
                                name: 'mdMieCPer'
                            },
                            {
                                data: 'mdMieCmie',
                                name: 'mdMieCmie'
                            },
                            {
                                data: 'mdMieNmie',
                                name: 'mdMieNmie'
                            },
                            {
                                data: 'mdMieClas',
                                name: 'mdMieClas'
                            },
                            {
                                data: '<button class="btn btn-primary"><i class="fa fa-cart-plus"></i></button>',
                                name: 'accion'
                            }
                        ]
                    });

                });

            });

        })
    </script>

@stop
