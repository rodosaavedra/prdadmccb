@extends('adminlte::page')

@section('title', 'Administrador')

@section('content_header')
    <h1>Listado de lideres por departamentos</h1>
@stop

@section('content')
<div class="table-responsive">
    <table id="madep" class="table table-striped table-bordered shadow-lg mt-4" style="width:100%">
        <thead class="bg-primary text-white">
            <tr>
                <th scope="col"></th>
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
                        <a href="/mdlid/{{ $madep->maDepCdep }}/edit" class="btn btn-info" title="Editar lideres"><i
                                class='fa fa-edit'></i></a>
                        <a class="btn btn-success text-light" data-toggle="modal" id="nuevo" data-target="#nuevoModal"
                            data-id="{{ $madep->maDepCdep }}" title="Nuevo lider"><i class="fas fa-plus-circle"></i></a>
                    </td>
                    <td>{{ $madep->maDepCdep }}</td>
                    <td>{{ $madep->maDepNdep }}</td>
                    <td>{{ $madep->maDepFini }}</td>
                    <td>{{ $madep->maDepObs }}</td>
                    <td>{{ $madep->maDepTdep }}</td>
                    {{-- <td>{{ $madep->maDepBaja }}</td> --}}
                    <td align="center"><input class="form-check-input" type="checkbox" value="{{ $madep->maDepbaja }}"
                            <?php echo $madep->maDepbaja == 0 ? ' checked' : ''; ?> id="maDepbaja" name="maDepbaja"></td>

                </tr>
            @endforeach
        </tbody>
    </table>
</div>
    <!--medium modal nuevo cargo-->
    <div class="modal fade" id="nuevoModal" tabindex="-1" role="dialog" aria-labelledby="mediumModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>NUEVA ASIGNACION DE LIDER</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="mediumBody">
                    <div>
                        <!---the result to be displayed apply here--->
                        <div class="box box-success">
                            <form action="/mdlid" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label for="" class="form-label">Lider</label>
                                    <select class="mdLidCmie form-control" name="mdLidCmie" id="mdLidCmie">
                                        <option>--Escoja un lider --</option>
                                        @foreach ($lider as $f)
                                            <option value="{{ $f['mdMieCmie'] }}">{{ $f['mdMieNmie'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Departamento/ministerio/comision</label>
                                    <select class="deptos form-control" name="deptos" id="deptos">
                                        <option>--Escoja un departamento --</option>
                                        @foreach ($deptos as $d)
                                            <option value="{{ $d['maDepCdep'] }}">{{ $d['maDepNdep'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Cargo / comision</label>
                                    <select class="mdLidCcar form-control" name="mdLidCcar" id="mdLidCcar">

                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Curso/grupo</label>
                                    <input id="mdLidCurGrp" name="mdLidCurGrp" type="text" class="form-control"
                                        tabindex="3">
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Gestion</label>
                                    {{-- <input id="mdLidGst" name="mdLidGst" type="text" class="form-control" tabindex="3"> --}}
                                    <select class="mdLidGst form-control" name="mdLidGst" id="mdLidGst">
                                        <option>--Escoja gestion activa --</option>
                                        @foreach ($gestion as $g)
                                            <option value="{{ $g['id'] }}">{{ $g['id'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Observaciones:</label>

                                    <textarea id="mdLidNotas" name="mdLidNotas" class="form-control" aria-label="Notas"></textarea>
                                </div>
                                <div class="mb-3">

                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" value="" id="mdLidBaja"
                                            name="mdLidBaja">
                                        <label class="form-check-label" for="mdLidBaja">
                                            Baja
                                        </label>
                                    </div>

                                </div>
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input mdLidActi" type="checkbox" value="" id="mdLidActi"
                                            name="mdLidActi">
                                        <label class="form-check-label" for="mdLidActi">
                                            Activo
                                        </label>
                                    </div>
                                </div>
                                <a href="/mdlid" class="btn btn-secondary"
                                    tabindex="6">Cancelar</a>
                                <button type="submit" class="btn btn-primary" tabindex="7">Guardar</button>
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
    @if (session('createdcar') == 'ok')
        <script>
            Swal.fire(
                'Creado!',
                'Registro de lider creado correctamente...!',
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
            $('#madep').DataTable({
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
                        this.submit();
                    }
                })

            })

        });
        $('#deptos').on('change', function(e) {
            var id = e.target.value;
            $.get('{{ url('get_Cargos') }}/' + id, function(data) {
                console.log('codigo seleccion depto ', id);
                console.log('respuesta: ', data);
                $('#mdLidCcar').empty();

                $.each(data, function(index, value) {
                    $("#mdLidCcar").append('<option value="' + value.maCarCcar + '">' +
                        value.maCarNom + '</option>');
                });
            });

        });
    </script>

@stop
