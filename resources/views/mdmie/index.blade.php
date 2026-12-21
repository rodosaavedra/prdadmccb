@extends('adminlte::page')

@section('title', 'Administrator')

@section('content_header')
    <h1>Listado de membresia</h1>
@stop

@section('content')
    <a href="mdmie/create" class="btn btn-primary mb-3">CREAR</a>
    <a href="repocumple" class="btn btn-primary mb-3">CUMPLEAÑEROS</a>
    <div class="table-responsive">
    <table id="mdmie" class="table table-striped table-bordered shadow-lg mt-4" style="width:100%">
        <thead class="bg-primary text-white">
            <tr>
                <th scope="col"></th>
                <th scope="col">Foto</th>
                <th scope="col">Nombre</th>
                <th scope="col">Familia</th>
                <th scope="col">Direccion</th>
                <th scope="col">Telefono</th>
                <th scope="col">Fecha nac.</th>

            </tr>
        </thead>
        <tbody>
            @foreach ($mdmies as $mdmie)
                        <?php
                        // Ruta de la imagen
                        $ruta = $mdmie->imagen;
                        // Verificar si la imagen existe
                        if (!$ruta) {
                        $ruta =  "../vistas/img/productos/default/anonymous.png";
                        }else { $ruta = "../". $ruta;}
                        echo ("<script>console.log('PHP ruta imagen: " . json_encode($ruta) . "');</script>");
                        ?>
                <tr>
                      <td>
{{-- mdmie/{{ $mdmie->mdMieCmie }}/edit --}}
                        <form action="{{ route('mdmie.destroy', $mdmie->mdMieCmie) }}" method="POST" class="form-delete">

                           {{--  <a class="btn btn-success text-light" data-toggle="modal" id="editar" data-target="#mModal"
                                data-id="{{ $mdmie->mdMieCmie }}" title="Modificar"><i class="fas fa-plus-circle"></i></a> --}}
                            <a href="{{ route('mdmie.edit', $mdmie) }}" class="btn btn-info"><i
                                    class='fa fa-edit'></i></a>
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger"><i class='fa fa-trash'></i></button>
                        </form>
                    </td>
                    <td><img src="<?php echo $ruta; ?>" width="70px"></td>
                    <td>{{ $mdmie->mdMieNmie }}</td>
                    <td>{{ $mdmie->familia }}</td>
                    <td>{{ $mdmie->mdMieDir }}</td>
                    <td>{{ $mdmie->mdMieTelf }}</td>
                    <td>{{ $mdmie->mdMieFnac }}</td>


                </tr>
            @endforeach
        </tbody>
    </table>
    </div>
    <!--medium modal-->
    <div class="modal fade" id="mModal" tabindex="-1" role="dialog" aria-labelledby="mediumModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>ACTUALIZAR</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="mediumBody">
                    <div>
                        <!---the result to be displayed apply here--->
                        <div class="box box-success">
                            <form action="/mdmie/updateLine/{{ $mdmie->mdMieCmie }}" method="POST"
                                class="form-horizontal form-updmie">
                                @csrf
                                @method('PUT')

                                <div class="mb-3">
                                    <label for="" class="form-label">Código</label>
                                    <input type="text" name="mdMieCmie" id="mdMieCmie" value="#"
                                        class="form-control" tabindex="1" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Nombre</label>
                                    <input id="mdMieNmie" name="mdMieNmie" type="text" class="form-control"
                                        tabindex="2">
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Direccion</label>
                                    <input id="mdMieDir" name="mdMieDir" type="text" class="form-control"
                                        tabindex="3">
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Telefono</label>
                                    <input id="mdMieTelf" name="mdMieTelf" type="text" class="form-control"
                                        tabindex="4">
                                </div>

                                <div class="mb-3">
                                    <label for="" class="form-label">Carnet de Identidad</label>
                                    <input id="mdMieCI" name="mdMieCI" type="text" class="form-control" tabindex="6">
                                </div>

                                <div class="mb-3">
                                    <label for="" class="form-label">Fecha de Nacimiento</label>
                                    <input id="mdMieFnac" name="mdMieFnac" type="date" class="form-control"
                                        tabindex="8">
                                </div>

                                <div class="mb-3">
                                    <label for="" class="form-label">Fecha de Conversion</label>
                                    <input id="mdMieFConv" name="mdMieFConv" type="date" class="form-control"
                                        tabindex="10">
                                </div>

                                <div class="mb-3">
                                    <label for="" class="form-label">Fecha de Bautizo</label>
                                    <input id="mdMieFBau" name="mdMieFBau" type="date" class="form-control"
                                        tabindex="12">
                                </div>

                                <div class="mb-3">
                                    <label for="" class="form-label">Clasificacion</label>
                                    <select name="mdMieClas" id="mdMieClas" class="form-control" tabindex="14">
                                        <option>--Escoja la clasificacion --</option>
                                        @foreach ($clasificacion as $clas)
                                            <option value="{{ $clas['maCatClas'] }}">{{ $clas['maCatNcat'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Familia</label>
                                    <select class="mdMieCfam form-control" name="mdMieCfam" id="mdMieCfam"
                                        tabindex="15">
                                        <option>--Escoja la familia --</option>
                                        @foreach ($familia as $f)
                                            <option value="{{ $f['mdFamCfam'] }}">{{ $f['mdFamDfam'] }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="" class="form-label">Parientes</label>
                                    <input id="mdMieParen" name="mdMieParen" type="text" class="form-control"
                                        tabindex="18">
                                </div>

                                <div class="mb-3">

                                    <div class="form-check">
                                        <input class="form-check-input mdMieBaja" type="checkbox" value=""
                                            id="mdMieBaja" name="mdMieBaja" tabindex="20">
                                        <label class="form-check-label" for="mdMieBaja">
                                            Baja
                                        </label>
                                    </div>

                                </div>

                                <button type="submit" id="cmdnuevo" class="btn btn-primary"
                                    tabindex="11">Guardar</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
    <link href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap5.min.css" rel="stylesheet">
@stop

@section('js')
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap5.min.js"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if (session('created') == 'ok')
        <script>
            Swal.fire(
                'Creado!',
                'Registro de membresia creado correctamente...!',
                'success'
            )
        </script>
    @endif
    @if (session('update') == 'ok')
        <script>
            Swal.fire({
                position: 'center',
                icon: 'success',
                title: 'Membresia actualizada, correctamente...!',
                showConfirmButton: false,
                timer: 1500
            })
        </script>
    @endif
    @if (session('deleted') == 'ok')
        <script>
            Swal.fire(
                'Eliminado!',
                'Registro de membresia eliminado permanentemente.',
                'success'
            )
        </script>
    @endif
    @if (session('updateLine') == 'ok')
        <script>
            Swal.fire({
                position: 'center',
                icon: 'success',
                title: 'Membresia actualizada, correctamente...!',
                showConfirmButton: false,
                timer: 1500
            })
        </script>
    @endif
    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-Token': $('meta[name=_token]').attr('content')
                }
            });

            $('#mdmie').DataTable({
                responsive: true,
                autoWidth: false,
                "lengthMenu": [
                    [5, 10, 50, -1],
                    [5, 10, 50, "All"]
                ],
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
                }
            });

            $('.form-delete').submit(function(e) {
                e.preventDefault();

                Swal.fire({
                    title: '¿Quiere eliminar el registro?',
                    text: "Se eliminara permanentemente!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Si, Eliminar!',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.submit();
                    }
                })

            });
        });

        $(document).on('click', '#editar', function(event) {
            event.preventDefault();
            // let href = $(this).attr('data-attr');
            var id = $(this).data('id');
            $('#mdMieCmie').val(id);
            //             var cod = $('#mdMieCmie').val();
            // alert(cod);
            $.ajax({
                url: "{{ route('mdfam.edit_mie') }}",
                data: "id=" + id + "&_token={{ csrf_token() }}",
                dataType: "json",
                method: "POST",
                success: function(result) {
                    console.log(result);
                    $('#mdMieNmie').val(result.mdMieNmie);
                    $('#mdMieDir').val(result.mdMieDir);
                    $('#mdMieTelf').val(result.mdMieTelf);
                    $('#mdMieCI').val(result.mdMieCI);
                    $('#mdMieFnac').val(result.mdMieFnac);
                    $('#mdMieFConv').val(result.mdMieFConv);
                    $('#mdMieFBau').val(result.mdMieFBau);
                    $('#mdMieClas').val(result.mdMieClas);
                    $('#mdMieCfam').val(result.mdMieCfam);
                    $('#mdMieParen').val(result.mdMieParen);
                },
                fail: function() {},
                beforeSend: function() {}
            });
        }); //mdMieCmie
        /*    $(document).on('change', '#mdMieCmie', function(event) {
               event.preventDefault();
               // let href = $(this).attr('data-attr');
               var id = $(this).val();
               //$('#mdMieCmie').val(id);

               $.ajax({
                   type: "post",
                   url: "edit_mie",
                   data: {
                       id: id
                   },
                   success: function(response) {
                       //alert("Se ha realizado el POST con exito " + msg);
                       console.log(response);
                   }
               });
           }); */
    </script>

@stop
