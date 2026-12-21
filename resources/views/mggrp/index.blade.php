@extends('adminlte::page')

@section('title', 'Administrator')

@section('content_header')
    <h1>Listado de grupos</h1>
@stop

@section('content')
    <a href="mggrp/create" class="btn btn-primary mb-3">CREAR</a>
    <meta name="_token" content="{!! csrf_token() !!}" />
      <div class="table-responsive">  
    <table id="mggrp" class="table table-striped table-bordered shadow-lg mt-4" style="width:100%">
        <thead class="bg-primary text-white">
            <tr>
                 <th scope="col"></th>
                <th scope="col">ID</th>
                <th scope="col">Zona</th>
                <th scope="col">Nombre grp</th>
                <th scope="col">Lider</th>
                <th scope="col">Anfitrion</th>
                <th scope="col">Direccion</th>
                <th scope="col">Telefono</th>
                <th scope="col">Estado</th>
                <th scope="col">Tipo grupo</th>
                <th scope="col">Fecha inicio</th>
               
            </tr>
        </thead>
        <tbody>
            @foreach ($mggrps as $mggrp)
                <tr>
                    <td>
                        <form action="{{ route('mggrp.destroy', $mggrp->mgGrpId) }}" method="POST" class="form-delete">
                            <a href="mggrp/{{ $mggrp->mgGrpId }}/edit" class="btn btn-info"><i
                                    class='fa fa-edit'></i></a>
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger"><i class='fa fa-trash'></i></button>
                        </form>
                    </td>
                    <td>{{ $mggrp->mgGrpId }}</td>
                    <td>{{ $mggrp->zona }}</td>
                    <td>{{ $mggrp->mgGrpNomb }}</td>
                    <td>{{ $mggrp->mgGrpLider }}</td>
                    <td>{{ $mggrp->mgGrpAnf }}</td>
                    <td>{{ $mggrp->mgGrpDir }}</td>
                    <td>{{ $mggrp->mgGrpTelf }}</td>
                    {{-- <td>{{ $mggrp->mgGrpStatus }}</td> --}}
                    <?php
                    if ($mggrp->mgGrpStatus != 0) {
                        echo '<td><button class="btn btn-success btn-xs btnActivar" idLocal="' . $mggrp->mgGrpId . '" estadoLocal="0">Activado</button></td>';
                    } else {
                        echo '<td><button class="btn btn-danger btn-xs btnActivar" idLocal="' . $mggrp->mgGrpId . '" estadoLocal="1">Desactivado</button></td>';
                    }
                    ?>
                    <td>{{ $mggrp->mgGrpTiGrp }}</td>
                    <td>{{ $mggrp->mgGrpFeini }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if (session('created') == 'ok')
        <script>
            Swal.fire(
                'Creado!',
                'Registro creado correctamente...!',
                'success'
            )
        </script>
    @endif
    @if (session('update') == 'ok')
        <script>
            Swal.fire({
                position: 'center',
                icon: 'success',
                title: 'Registro actualizado, correctamente...!',
                showConfirmButton: false,
                timer: 1500
            })
        </script>
    @endif
    @if (session('deleted') == 'ok')
        <script>
            Swal.fire(
                'Eliminado!',
                'Registro eliminado permanentemente.',
                'success'
            )
        </script>
    @endif
    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-Token': $('meta[name=_token]').attr('content')
                }
            });
        });
        $(document).ready(function() {
            $('#mggrp').DataTable({
                "lengthMenu": [
                    [5, 10, 50, -1],
                    [5, 10, 50, "All"]
                ],
                responsive: true,
                autoWidth: false,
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
                        // Swal.fire(
                        //   'Deleted!',
                        //   'Your file has been deleted.',
                        //   'success'
                        // )

                        this.submit();
                    }
                })

            })

            $("#mggrp").on("click", ".btnActivar", function() {
                var idLocal = $(this).attr("idLocal");
                var estadoLocal = $(this).attr("estadoLocal");
                console.log(idLocal, estadoLocal);

                $.ajax({
                    type: "post",
                    url: "estadoMggrp",
                    data: {
                        idLocal: idLocal,
                        estadoLocal: estadoLocal
                    },
                    success: function(respuesta) {
                        // alert("Se ha realizado el POST con exito " + respuesta);
                        //console.log(respuesta);
                        if (window.matchMedia("(max-width:767px)").matches) {
                            // swal({
                            //     title: "El estado del grupo ha sido actualizado",
                            //     type: "success",
                            //     confirmButtonText: "¡Cerrar!"
                            // }).then(function(result) {
                            //     if (result.value) {
                            //         window.location = "";
                            //     }
                            // });
                            Swal.fire({
                                position: 'center',
                                icon: 'success',
                                title: "El estado del grupo ha sido actualizado",
                                type: "success",
                                showConfirmButton: false,
                                timer: 1500
                            })
                        }
                    }
                })

                if (estadoLocal == 0) {

                    $(this).removeClass('btn-success');
                    $(this).addClass('btn-danger');
                    $(this).html('Desactivado');
                    $(this).attr('estadoLocal', 1);

                } else {

                    $(this).addClass('btn-success');
                    $(this).removeClass('btn-danger');
                    $(this).html('Activado');
                    $(this).attr('estadoLocal', 0);

                }

            })

        });
    </script>

@stop
