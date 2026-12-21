@extends('adminlte::page')

@section('title', 'Administrador')

@section('content_header')
    <h1>Listado de departamentos x membresia</h1>
@stop

@section('content')
    <a href="mdmiedep/create" class="btn btn-primary mb-3">CREAR</a>
<div class="table-responsive">
    <table id="mdmiedep" class="table table-striped table-bordered shadow-lg mt-4" style="width:100%">
        <thead class="bg-primary text-white">
            <tr>
                <th scope="col">Acciones</th>
                <th scope="col">ID</th>
                <th scope="col">Nombre</th>
                <th scope="col">Fecha ini</th>
                <th scope="col">Notas</th>
                <th scope="col">Tipo departamento</th>
                <th scope="col">Estado</th>
               
            </tr>
        </thead>

        <tbody>
            @foreach ($madeps as $madep)
                <tr>
                     <td>
                        <form action="{{ route('mdmiedep.destroy', $madep->maDepCdep) }}" method="POST" class="form-delete">
                            <a href="/mdmiedep/{{ $madep->maDepCdep }}/edit" class="btn btn-info" title="Editar membresia"><i
                                class='fa fa-edit'></i></a>
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger"><i
                                class='fa fa-trash'></i></button>
                        </form>
                    </td>
                    <td>{{ $madep->maDepCdep }}</td>
                    <td>{{ $madep->maDepNdep }}</td>
                    <td>{{ $madep->maDepFini }}</td>
                    <td>{{ $madep->maDepObs }}</td>
                    <td>{{ $madep->maDepTdep }}</td>
                    <td align="center"> <input class="form-check-input" type="checkbox" value="{{ $madep->maDepbaja }}"
                        <?php echo $madep->maDepbaja == 0 ? 'checked' : ''; ?> id="maDepbaja" name="maDepbaja"></td>
                   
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
            $('#mdmiedep').DataTable({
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
