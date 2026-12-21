@extends('adminlte::page')

@section('title', 'Administrador')

@section('content_header')
    <h5>MANTENIMIENTO DE REGISTRO DE DIEZMERAS</h5>
@stop

@section('content')
    <div class="row">
        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
            <div class="card border-primary mb-3" style="max-width: 36rem;">
                <div class="card-header text-warning">Gestion en curso</div>
                <div class="card-body text-warning">
                    <form action="/gdzmo/storedlle" method="POST">
                        @csrf

                        <div class="form-group">
                            <select name="gestion" id="gestion" class="form-control" readonly>
                                @foreach ($gestion as $g)
                                    <option value="{{ $g->id }}">
                                        {{ $g->id }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-warning text-light" tabindex="3">Regenerar/meses</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
            <div class="card border-primary mb-3" style="max-width: 36rem;">
                <div class="card-header text-success">Agregar file de diezmeras</div>
                <div class="card-body text-success">
                    <form action="{{ route('gdzmo.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="" class="form-label">Código de filigresia</label>

                            <select name="mdMieCmie" id="mdMieCmie" class="mdMieCmie form-control" tabindex="1">
                                <option>--Escoja un nombre de la membresia --</option>
                                @foreach ($miembros as $c)
                                    <option value="{{ $c['mdMieCmie'] }}">{{ $c['mdMieNmie'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">nro de diezmera</label>
                            <input id="nrodzmra" name="nrodzmra" type="text" class="form-control" tabindex="2">
                        </div>
                        <p class="md:space-x-1 space-y-1 md:space-y-0 mb-4">
                            <button class="btn btn-default" type="button" data-bs-toggle="collapse"
                                data-bs-target=".multi-collapse" aria-expanded="false"
                                aria-controls="multiCollapseExample1"><i class="fas fa-plus-circle"></i> Notas</button>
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
                <div class="card-header text-primary">Detalle de registro de diezmeras</div>
                <div class="card-body text-primary">
                    <?php $cont = 0; ?>

                    <div class="table-responsive">
                        <table id="madepc" class="table table-striped table-bordered shadow-lg mt-4 madepc"
                            style="width:100%">
                            <thead class="bg-primary text-white">
                                <tr>
                                    <th scope="col">No</th>
                                    <th scope="col">Codigo</th>
                                    <th scope="col">Nombres</th>
                                    <th scope="col">Total</th>
                                    <th scope="col">Estado</th>
                                    <th scope="col">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @isset($diezmos)
                                    @foreach ($diezmos as $m)
                                        <?php $cont++; ?>
                                        <tr>
                                            <td> {{ $m->nro_dzmo }}</td>
                                            <td> {{ $m->id_mie }}</td>
                                            <td> {{ $m->persona }}</td>
                                            <td> {{ $m->total }}</td>
                                            {{-- <td> {{ $m->estado }}</td> --}}
                                            <?php
                                            if ($m->estado != 0) {
                                                echo '<td><button class="btn btn-success btn-xs btnActivar" idLocal="' . $m->id . '" estadoLocal="0">Activado</button></td>';
                                            } else {
                                                echo '<td><button class="btn btn-danger btn-xs btnActivar" idLocal="' . $m->id . '" estadoLocal="1">Desactivado</button></td>';
                                            }
                                            ?>
                                            <td>
                                                <form action="{{ route('gdzmo.destroy', $m->id) }}" method="POST"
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
                                                <a href="{{ route('gdzmo.editddzmo', $m->id) }}" class="btn btn-warning"><i
                                                        class='fa fa-bars'></i></a>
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
                            <form action="{{ 'gdzmo.store' }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="" class="form-label">Codigo</label>
                                    <input id="id" name="id" type="text" class="form-control"
                                        tabindex="3" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Código depto</label>
                                    {{--    <select id="mdMieDepCdep" name="mdMieDepCdep" class="mdMieDepCdep form-control"
                                        tabindex="1">
                                        <option>--Escoja un departamento --</option>
                                        @foreach ($deptos as $c)
                                            <option value="{{ $c['maDepCdep'] }}">{{ $c['maDepNdep'] }}</option>
                                        @endforeach
                                    </select> --}}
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

                                <a href="/diezmo/{{ $madep->maDepCdep ?? ' ' }}/edit" class="btn btn-secondary"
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

                            <form action="/gdzmo/updatemie/{{ $m->id ?? ' ' }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="lid" id="lid" class="form-control" />
                                <div class="mb-3">
                                    <label for="" class="form-label">Nro diezmera</label>
                                    <input type="text" id="lnro_dzmo" name="lnro_dzmo" class="form-control" />
                                </div>

                                <div class="mb-3">
                                    <label for="" class="form-label">Notas:</label>
                                    <textarea id="lnotas" name="lnotas" class="form-control" aria-label="Notas"></textarea>
                                </div>

                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="lestado" name="lestado">
                                        <label class="form-check-label" for="lestado">
                                            Activo
                                        </label>
                                    </div>
                                </div>

                                {{-- <a href="/diezmo/{{ $madep->maDepCdep }}/edit" class="btn btn-secondary">Cancelar</a> --}}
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
    @if (session('create') == 'ok')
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
    @if (session('update') == 'ok')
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
            $.ajaxSetup({
                headers: {
                    'X-CSRF-Token': $('meta[name=_token]').attr('content')
                }
            });
        });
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

            $("#madepc").on("click", ".btnActivar", function() {
                var idLocal = $(this).attr("idLocal");
                var estadoLocal = $(this).attr("estadoLocal");
                var _token = $("input[name=_token]").val();
                console.log(idLocal, estadoLocal);

                $.ajax({
                    type: "post",
                    url: "estadoDiezmo",
                    data: {
                        idLocal: idLocal,
                        estadoLocal: estadoLocal,
                        _token: _token
                    },
                    success: function(respuesta) {

                        if (window.matchMedia("(max-width:767px)").matches) {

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
        })
        $(document).on('click', '#editar', function(event) {

            event.preventDefault();

            var id = $(this).data('id');

            $.ajax({
                url: "{{ route('gdzmo.editdzmo') }}",
                data: "id=" + id + "&_token={{ csrf_token() }}",
                dataType: "json",
                method: "POST",
                success: function(result) {
                    console.log("resultado consulta: ", result.diezmo.id);
                    $('#lid').val(result.diezmo.id);
                    $('#lnro_dzmo').val(result.diezmo.nro_dzmo);
                    $('#lnotas').val(result.diezmo.notas);
                    $('#lestado').val(result.diezmo.estado);

                },
                fail: function() {},
                beforeSend: function() {}
            });
        });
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

        $(document).on('click', '#nuevo', function(event) {
            event.preventDefault();
            // let href = $(this).attr('data-attr');
            var id = $(this).data('id');
            $('#id').val(id);

        });
    </script>
@stop
