@extends('adminlte::page')

@section('title', 'Admin ccb')

@section('content_header')
    <h1>Registro de ingresos por diezmos</h1>
@stop

@section('content')
    <a href="{{ route('diezmo.create') }}" class="btn btn-primary mb-3">CREAR</a>

    <table id="mdper" class="table table-striped table-bordered shadow-lg mt-4" style="width:100%">
        <thead class="bg-primary text-white">
            <tr>
                <th scope="col">#</th>
                <th scope="col">Fecha</th>
                <th scope="col">Recibi de</th>
                <th scope="col">Concepto</th>
                <th scope="col">Importe</th>
                <th scope="col"></th><th scope="col"></th><th scope="col"></th><th scope="col"></th>
            </tr>
        </thead>
        <tbody>
            @isset($diezmos)
                @foreach ($diezmos as $dz)
                    <tr>
                        <td>{{ $dz->NumeroComprobante }}</td>
                        <td>{{ $dz->Fecha }}</td>
                        <td>{{ $dz->RecicbiDe }}</td>
                        <td>{{ $dz->PorConceptoDe }}</td>
                        <td>{{ $dz->Monto }}</td>
                        <td><a href="/diezmo/{{ $dz->id }}/edit" title="Imprimir comprobante" target="_blank"><i
                            class='fa fa-edit'></i></a></td>

                        <td><a href="{{ route('reports.comprobante', $dz->nrocomp) }}"
                            title="Imprimir comprobante" target="_blank">
                            <i class="fa fa-file-pdf"></i>
                        </a></td>
                        <td><a href="{{ route('reports.dllediezmos', $dz->id) }}"
                            title="Imprimir detalle de diezmos" target="_blank">
                            <i class="fa fa-file-pdf"></i>
                        </a></td>
                        <td>
                            <form action="{{ route('diezmo.destroy', $dz->id) }}" method="POST" class="form-delete">
                                @csrf
                                @method('DELETE')
                                <button type="submit"><i class='fa fa-trash'></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            @endisset
        </tbody>
    </table>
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
    <script>
        $(document).ready(function() {
            $('#mdper').DataTable({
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
