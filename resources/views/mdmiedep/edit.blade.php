@extends('adminlte::page')

@section('title', 'Administrador')

@section('content_header')
    <h5>MANTENIMIENTO DE MEMBRESIA POR DEPARTAMENTOS</h5>
@stop

@section('content')
    <div class="row">
        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
            <div class="card border-primary mb-3" style="max-width: 36rem;">
                <div class="card-header text-warning">Descripcion Departamentos</div>
                <div class="card-body text-warning">
                    <form action="/mdmiedep/{{ $madep->maDepCdep ?? ' ' }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="" class="form-label">Código</label>
                            <input id="maDepCdep" name="maDepCdep" type="text" class="form-control" tabindex="1"
                                value="{{ $madep->maDepCdep ?? ' ' }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="" class="form-label">Nombre</label>
                            <input id="maDepNdep" name="maDepNdep" type="text" class="form-control" tabindex="2"
                                value="{{ $madep->maDepNdep ?? ' ' }}" readonly>
                        </div>
                        <p class="md:space-x-1 space-y-1 md:space-y-0 mb-4">
                            <button class="btn btn-default" type="button" data-bs-toggle="collapse"
                                data-bs-target=".multi-collapse" aria-expanded="false"
                                aria-controls="multiCollapseExample2"><i class="fas fa-plus-circle"></i> Datos del
                                Departamento</button>
                        </p>
                        <div class="row">
                            <div class="col">
                                <div class="collapse multi-collapse" id="multiCollapseExample2">
                                    <div class="card card-body">
                                        <div class="mb-3">
                                            <label for="" class="form-label">Cantidad</label>
                                            <input id="maDepCant" name="maDepCant" type="text" class="form-control"
                                                tabindex="3" value="{{ $madep->maDepCant ?? ' ' }}">
                                        </div>

                                        <div class="mb-3">
                                            <label for="" class="form-label">Tipo depto/comision</label>
                                            <select name="maDepTdep" id="maDepTdep" class="form-control" tabindex="4">
                                                <option value="{{ $madep->maDepTdep ?? ' ' }}">
                                                    {{ $madep->maDepTdep ?? ' ' }}</option>
                                                <option value="MINISTERIO">MINISTERIO</option>
                                                <option value="COMISION">COMISION</option>
                                                <option value="EDUCACION">EDUCACION</option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label for="" class="form-label">Observaciones:</label>

                                            <textarea id="maDepObs" name="maDepObs" class="form-control"
                                                aria-label="Notas">"{{ $madep->maDepObs ?? ' ' }}"</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <a href="/mdmiedep" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-warning text-light" tabindex="3">Guardar</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
            <div class="card border-primary mb-3" style="max-width: 36rem;">
                <div class="card-header text-success">Agregar Nueva Membresia</div>
                <div class="card-body text-success">
                    <form action="/mdmiedep/storemie" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="" class="form-label">Código de filigresia</label>
                            <input id="mdMieCdep" name="mdMieCdep" type="hidden" value="{{ $madep->maDepCdep ?? ' ' }}"
                                tabindex="1">
                            <select name="mdMieCmie" id="mdMieCmie" class="mdMieCmie form-control" tabindex="2">
                                <option>--Escoja un nombre de la membresia --</option>
                                @foreach ($miembros as $c)
                                    <option value="{{ $c['mdMieCmie'] }}">{{ $c['mdMieNmie'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Tipo membresia</label>
                            <select name="mdMieTmie" id="mdMieTmie" class="form-control" tabindex="3">
                                <option>-- ESCOJA UNA OPCION --</option>
                                <option value="ACTIVO">ACTIVO</option>
                                <option value="PASIVO">PASIVO</option>

                            </select>
                        </div>
                        <p class="md:space-x-1 space-y-1 md:space-y-0 mb-4">
                            <button class="btn btn-default" type="button" data-bs-toggle="collapse"
                                data-bs-target=".multi-collapse" aria-expanded="false"
                                aria-controls="multiCollapseExample1"><i class="fas fa-plus-circle"></i> Datos de
                                Membresia</button>
                        </p>
                        <div class="row">
                            <div class="col">
                                <div class="collapse multi-collapse" id="multiCollapseExample1">
                                    <div class="card card-body">
                                        <div class="mb-3">
                                            <label for="" class="form-label">Notas:</label>

                                            <textarea id="mdMieNotas" name="mdMieNotas" class="form-control" aria-label="Notas" tabindex="4"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success text-light" tabindex="3">Agregar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="card border-success mb-3" style="max-width: 72rem;">
                <div class="card-header text-primary">Detalle de Membresia por Departamentos</div>
                <div class="card-body text-primary">
                    <?php $cont = 0; ?>
                    {{-- <a class="btn btn-primary text-light" data-toggle="modal" id="nuevo" data-target="#nuevoModal"
                        data-id="{{ $madep->maDepCdep ?? ' ' }}" title="Nuevo"><i class="fas fa-plus-circle"></i></a> --}}
                 <div class="table-responsive">       
                    <table id="madepc" class="table table-striped table-bordered shadow-lg mt-4 madepc" style="width:100%">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th scope="col">No</th>
                                <th scope="col">Codigo</th>
                                <th scope="col">Nombres</th>
                                <th scope="col">Tipo membresia</th>
                                <th scope="col">Estado</th>
                                <th scope="col">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @isset($mdmiedep)
                                @foreach ($mdmiedep as $m)
                                    <?php $cont++; ?>
                                    <tr>
                                        <td> {{ $cont }}</td>
                                        <td> {{ $m->id }}</td>
                                        <td> {{ $m->persona }}</td>
                                        <td> {{ $m->mdMieDepTmie }}</td>
                                        <td> {{ $m->mdMieDepBaja }}</td>
                                        <td>
                                            <form action="{{ route('mdmiedep.destroymie', $m->id) }}" method="POST"
                                                class="form-delete" id="form-delete" name="form-delete">
                                                <a class="btn btn-primary text-light" data-toggle="modal" id="editar"
                                                    data-target="#editarModal" data-id="{{ $m->id }}"
                                                    title="Modificar"><i class="fa fa-edit"></i></a>
                                                {{-- <a href="/mddep/editcar/{{ $m->maCarCcar }}" class="btn btn-info"><i
                                                    class='fa fa-edit'></i></a> --}}
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger"><i
                                                        class='fa fa-trash'></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            @endisset
                        </tbody>
                    </table>
                  </div>  
                </div>
            </div>
        </div>
    </div>
    <!--medium modal nuevo cargo-->
    <div class="modal fade" id="nuevoModal" tabindex="-1" role="dialog" aria-labelledby="mediumModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>NUEVA MEMBRESIA</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="mediumBody">
                    <div>
                        <!---the result to be displayed apply here--->
                        <div class="box box-success">
                            <form action="/mdmiedep/store" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="" class="form-label">Codigo</label>
                                    <input id="id" name="id" type="text" class="form-control" tabindex="3" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Código depto</label>
                                    <select id="mdMieDepCdep" name="mdMieDepCdep" class="mdMieDepCdep form-control"
                                        tabindex="1">
                                        <option>--Escoja un departamento --</option>
                                        @foreach ($deptos as $c)
                                            <option value="{{ $c['maDepCdep'] }}">{{ $c['maDepNdep'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Código de filigresia</label>

                                    <select name="mdMieDepCmie" id="mdMieDepCmie" class="mdMieDepCmie form-control"
                                        tabindex="2">
                                        <option>--Escoja un nombre de la membresia --</option>
                                        @foreach ($miembros as $c)
                                            <option value="{{ $c['mdMieCmie'] }}">{{ $c['mdMieNmie'] }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="" class="form-label">Tipo membresia</label>
                                    <select name="mdMieDepTmie" id="mdMieDepTmie" class="form-control" tabindex="3">
                                        <option>-- ESCOJA UNA OPCION --</option>
                                        <option value="ACTIVO">ACTIVO</option>
                                        <option value="PASIVO">PASIVO</option>

                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="" class="form-label">Notas:</label>

                                    <textarea id="mdMieDepNotas" name="mdMieDepNotas" class="form-control" aria-label="Notas" tabindex="4"></textarea>
                                </div>


                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="" id="mdMieDepBaja"
                                            name="mdMieDepBaja" tabindex="5">
                                        <label class="form-check-label" for="mdMieDepBaja">
                                            Baja
                                        </label>
                                    </div>
                                </div>

                                <a href="/mdmiedep/{{ $madep->maDepCdep ?? ' ' }}/edit" class="btn btn-secondary"
                                    tabindex="6">Cancelar</a>
                                <button type="submit" class="btn btn-primary" tabindex="7">Guardar</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!--medium modal editar-->
    <div class="modal fade" id="editarModal" tabindex="-1" role="dialog" aria-labelledby="mediumModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>ACTUALIZAR MEMBRESIA</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="mediumBody">
                    <div>
                        <!---the result to be displayed apply here--->
                        <div class="box box-success">
                            <form action="/mdmiedep/updatemie/{{ $m->id ?? ' ' }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="mb-3">
                                    <label for="" class="form-label">Codigo</label>
                                    <input id="lid" name="lid" type="text" class="form-control" tabindex="3" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Código depto</label>
                                    {{-- <input id="mdMieDepCdep" name="mdMieDepCdep" type="text" class="form-control" value="{{ $mdmiedep->depto }}"> --}}
                                    <select id="lmdMieDepCdep" name="lmdMieDepCdep" class="lmdMieDepCdep form-control"
                                        tabindex="1">
                                        <option value="{{ $m->mdMieDepCdep ?? ' ' }}">{{ $m->depto ?? ' ' }}</option>
                                        @foreach ($deptos as $c)
                                            <option value="{{ $c['maDepCdep'] }}">{{ $c['maDepNdep'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Código de filigresia</label>
                                    {{-- <input id="mdMieDepCmie" name="mdMieDepCmie" type="text" class="form-control" value="{{ $mdmiedep->persona }}"> --}}
                                    <select name="lmdMieDepCmie" id="lmdMieDepCmie" class="mdMieDepCmie form-control"
                                        tabindex="2">
                                        <option value="{{ $m->mdMieDepCmie ?? ' ' }}">{{ $m->persona ?? ' ' }}"
                                        </option>
                                        @foreach ($miembros as $c)
                                            <option value="{{ $c['mdMieCmie'] }}">{{ $c['mdMieNmie'] }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="" class="form-label">Tipo membresia</label>
                                    <select name="lmdMieDepTmie" id="lmdMieDepTmie" class="form-control">
                                        <option value="{{ $m->mdMieDepTmie ?? ' ' }}">{{ $m->mdMieDepTmie ?? ' ' }}
                                        </option>
                                        <option value="ACTIVO">ACTIVO</option>
                                        <option value="PASIVO">PASIVO</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="" class="form-label">Notas:</label>
                                    <textarea id="lmdMieDepNotas" name="lmdMieDepNotas" class="form-control" value="{{ $m->mdMieDepNotas ?? '' }}"
                                        aria-label="Notas"></textarea>
                                </div>

                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox"
                                            value="{{ $m->mdMieDepBaja ?? '' }}" <?php echo $m->mdMieDepBaja == 1 ? ' checked' : ''; ?> id="lmdMieDepBaja"
                                            name="lmdMieDepBaja">
                                        <label class="form-check-label" for="lmdMieDepBaja">
                                            Baja
                                        </label>
                                    </div>
                                </div>

                                <a href="/mdmiedep/{{ $madep->maDepCdep }}/edit" class="btn btn-secondary">Cancelar</a>
                                <button type="submit" class="btn btn-primary">Guardar</button>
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
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
        <link href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap5.min.css" rel="stylesheet">
@stop

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap5.min.js"></script>
    @if (session('createdcar') == 'ok')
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
                title: 'Registro de departamento actualizado, correctamente...!',
                showConfirmButton: false,
                timer: 1500
            })
        </script>
    @endif
    @if (session('updatecar') == 'ok')
        <script>
            Swal.fire({
                position: 'center',
                icon: 'success',
                title: 'Datos actualizado, correctamente...!',
                showConfirmButton: false,
                timer: 1500
            })
        </script>
    @endif
    @if (session('deleted') == 'ok')
        <script>
            Swal.fire(
                'Eliminado!',
                'Membresia eliminada permanentemente.',
                'success'
            )
        </script>
    @endif
    <script type="text/javascript">
        $(document).ready(function() {
            $('.mdMieCmie').select2()
        })
        $(document).ready(function() {
            //$('.mdMieCfam').select2()

            $('#madepc').DataTable({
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
        })

        $(document).on('submit', '#form-delete', function(e) {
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
        $(document).on('click', '#editar', function(event) {
            event.preventDefault();
            // let href = $(this).attr('data-attr');
            var id = $(this).data('id');
            //alert(id);
            //$('#lid').val(id);
            //             var cod = $('#mdMieCmie').val();
            // alert(cod);
            $.ajax({
                url: "{{ route('mdmiedep.edit_mie') }}",
                data: "id=" + id + "&_token={{ csrf_token() }}",
                dataType: "json",
                method: "POST",
                success: function(result) {
                    console.log("resultado consulta: ", result);
                    $('#lid').val(result.id);
                    $('#lmdMieDepCdep').val(result.mdMieDepCdep);
                    $('#lmdMieDepCmie').val(result.mdMieDepCmie);
                    $('#lmdMieDepTmie').val(result.mdMieDepTmie);
                    $('#lmdMieDepNotas').val(result.mdMieDepNotas);
                    $('#lmdMieDepBaja').val(result.mdMieDepBaja);
                },
                fail: function() {},
                beforeSend: function() {}
            });
        });
        $(document).on('click', '#nuevo', function(event) {
            event.preventDefault();
            // let href = $(this).attr('data-attr');
            var id = $(this).data('id');
            $('#id').val(id);

        });
    </script>
@stop
