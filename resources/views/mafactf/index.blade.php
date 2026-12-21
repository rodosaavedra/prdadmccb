@extends('adminlte::page')

@section('title', 'Activos fijos | CC Bondad')

@section('content_header')
    <section class="content-header">
        <h1>
            Gestion activos fijos
            <small>Listado</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('afijo.index') }}"><i class="fa fa-home"></i>&nbsp; Principal</a></li>
            <li class="ml-2 active"><a href="{{ route('mafactf.create') }}">Crear nuevo</a></li>
        </ol>
    </section>
@stop

@section('content')

    @if ($mafactfs->count() > 0)

        <table id="mdper" class="table text-center table-striped table-bordered shadow-lg mt-4" style="width:100%">
            <thead class="bg-primary text-white">
                <tr>
                    <th scope="col">Nº</th>
                    <th scope="col">Descripcion</th>
                    <th scope="col">Area</th>
                    <th scope="col">Tipo A F</th>
                    <th scope="col">Color</th>
                    <th scope="col">Cantidad</th>
                    <th scope="col">Creado por</th>
                    <th scope="col">Creado</th>
                    <th scope="col"></th>
                    <th scope="col"></th>
                    <th scope="col"></th>
                </tr>
            </thead>
            <tbody>
                @php $cont=1; @endphp
                @foreach ($mafactfs as $mafactf)
                    <tr>
                        <td>{{ $cont }}</td>
                        <td>{{ $mafactf->mafActFDesc }}</td>
                        <td>{{ $mafactf->area }}</td>
                        <td>{{ $mafactf->tipoaf }}</td>
                        <td>{{ $mafactf->mafActFColor }}</td>
                        <td>{{ $mafactf->mafActFCant }}</td>
                        <td>{{ $mafactf->usuario }}</td>
                        <td>{{ $mafactf->mafActFFecha }}</td>
                      <td>
                            <a href="{{ route('mafactf.show', $mafactf) }}" title="Ver detalles">
                                <i class="fa fa-eye"></i>
                            </a>
                        </td>
                        <td>
                            <a href="{{ route('mafactf.edit', $mafactf->id) }}" title="Editar el activo fijo">
                                <i class="fa fa-edit"></i>
                            </a>
                        </td>
                          <td>
                            <a href="{{ route('mafactf.changeState', $mafactf->id) }}" title="Cambiar disponibilidad">
                                @if ($mafactf->mafActFBaja == 0)
                                    <i class="fa fa-check-square"></i>
                                @else
                                    <i class="fa fa-square"></i>
                                @endif
                            </a>
                        </td>
                    </tr>
                    @php $cont++; @endphp
                @endforeach
            </tbody>
        </table>
        <br>
        {{--  --}}
    @endif


@stop

@section('css')
    {{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
    {{-- <link href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap5.min.css" rel="stylesheet"> --}}
    <!-- Estilos de DataTables (puedes cambiar la versión según tus necesidades) -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css">
@stop

@section('js')


<!-- Script de DataTables -->
<script type="text/javascript" src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>

{{--     <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap5.min.js"></script> --}}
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


    <script>


        $(document).ready(function() {
            $('#mdper').DataTable({
                "paging": true,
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
        });
    </script>

@stop
