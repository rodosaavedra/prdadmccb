@extends('adminlte::page')

@section('title', 'administrator')

@section('content_header')
    <h1>Listado de lideres</h1>
@stop

@section('content')
    <a href="mdlid/create" class="btn btn-primary mb-3">CREAR</a>
<?php $cont=0;?>
<div class="table-responsive">
    <table id="mdlid" class="table table-striped table-bordered shadow-lg mt-4" style="width:100%">
        <thead class="bg-primary text-white">
            <tr>
                <th scope="col"></th>
                <th scope="col">#</th>
                <th scope="col">Codigo</th>
                <th scope="col">Lider</th>
                {{-- <th scope="col">Cargo</th>
                <th scope="col">Departamento</th> --}}
                <th scope="col">Gestion</th>
                {{-- <th scope="col">Curso/grupo</th>
                <th scope="col">Notas</th>
                <th scope="col">Activo</th> --}}

            </tr>
        </thead>
        <tbody>
            @foreach ($mdlids as $mdlid)
                <?php $cont++;?>
                <tr>
                    <td>
                        <form action="{{ route('mdlid.destroy', $mdlid->mdLidCmie) }}" method="POST"
                            class="form-delete">
                            <a href="{{ route('editld', $mdlid->mdLidCmie) }}" class="btn btn-info"><i
                                    class='fa fa-edit'></i></a>
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger"><i class='fa fa-trash'></i></button>
                        </form>
                    </td>
                    <td>{{ $cont }}</td>
                    <td>{{ $mdlid->mdLidCmie }}</td>
                    <td>{{ $mdlid->lider }}</td>
                    {{-- <td>{{ $mdlid->cargo }}</td>
                    <td>{{ $mdlid->depto }}</td> --}}
                    <td>{{ $mdlid->mdLidGst }}</td>
                    {{-- <td>{{ $mdlid->mdLidCurGrp }}</td>
                    <td>{{ $mdlid->mdLidNotas }}</td>
                    <td>{{ $mdlid->mdLidActi }}</td> --}}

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
            $('#mdlid').DataTable({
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
