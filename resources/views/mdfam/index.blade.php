@extends('adminlte::page')

@section('title', 'Administrador')

@section('content_header')
    <h1>Listado de familias</h1>
@stop

@section('content')
    <a href="mdfam/create" class="btn btn-primary mb-3">CREAR</a>
 <div class="table-responsive">  
    <table id="mdfam" class="table table-striped table-bordered shadow-lg mt-4" style="width:100%">
        <thead class="bg-primary text-white">
            <tr>
                <th scope="col"></th>
                <th scope="col">ID</th>
                <th scope="col">Familia</th>
                <th scope="col">Nombre padre</th>
                <th scope="col">Nombre madre</th>
                <th scope="col">Nro int.</th>
                <th scope="col">Direccion</th>
               
            </tr>
        </thead>
        <tbody>
            @foreach ($mdfams as $mdfam)
                <tr>
                     <td>
                        <form action="{{ route('mdfam.destroy', $mdfam->mdFamCfam) }}" method="POST" class="form-delete">
                            <a href="/mdfam/{{ $mdfam->mdFamCfam }}/edit" class="btn btn-info"><i
                                class='fa fa-edit'></i></a>
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger"><i
                                class='fa fa-trash'></i></button>
                        </form>
                    </td>
                    <td>{{ $mdfam->mdFamCfam }}</td>
                    <td>{{ $mdfam->mdFamDfam }}</td>
                    <td>{{ $mdfam->mdFamPadre }}</td>
                    <td>{{ $mdfam->mdFamMadre }}</td>
                    <td>{{ $mdfam->mdFamNInt }}</td>
                    <td>{{ $mdfam->mdFamDir }}</td>
                   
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
            $('#mdfam').DataTable({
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
