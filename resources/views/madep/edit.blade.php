@extends('adminlte::page')

@section('title', 'Administrador')

@section('content_header')
    <h1>EDICION MINISTERIOS/DEPARTAMENTOS/COMISIONES</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
            <div class="card border-primary mb-3" style="max-width: 36rem;">
                <div class="card-header">Descripcion</div>
                <div class="card-body text-primary">
                    <form action="/madep/{{ $madep->maDepCdep }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="" class="form-label">Código</label>
                            <input id="maDepCdep" name="maDepCdep" type="text" class="form-control" tabindex="1"
                                value="{{ $madep->maDepCdep }}">
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Nombre</label>
                            <input id="maDepNdep" name="maDepNdep" type="text" class="form-control" tabindex="2"
                                value="{{ $madep->maDepNdep }}">
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Cantidad</label>
                            <input id="maDepCant" name="maDepCant" type="text" class="form-control" tabindex="3"
                                value="{{ $madep->maDepCant }}">
                        </div>

                        <div class="mb-3">
                            <label for="" class="form-label">Tipo depto/comision</label>
                            <select name="maDepTdep" id="maDepTdep" class="form-control" tabindex="4">
                                <option value="{{ $madep->maDepTdep }}">{{ $madep->maDepTdep }}</option>
                                <option value="MINISTERIO">MINISTERIO</option>
                                <option value="COMISION">COMISION</option>
                                <option value="EDUCACION">EDUCACION</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="" class="form-label">Fecha de inicio</label>
                            <input id="maDepFini" name="maDepFini" type="date" class="form-control" tabindex="4"
                                value="{{ $madep->maDepFini }}">
                        </div>

                        <div class="mb-3">
                            <label for="" class="form-label">Observaciones:</label>

                            <textarea id="maDepObs" name="maDepObs" class="form-control" aria-label="Notas">"{{ $madep->maDepObs }}"</textarea>
                        </div>

                        <div class="mb-3">

                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" value="{{ $madep->maDepLun }}"
                                    <?php echo $madep->maDepLun == 1 ? ' checked' : ''; ?> id="maDepLun" name="maDepLun">
                                <label class="form-check-label" for="maDepLun">
                                    Lunes
                                </label>
                            </div>

                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="{{ $madep->maDepMar }}"
                                    <?php echo $madep->maDepMar == 1 ? ' checked' : ''; ?> id="maDepMar" name="maDepMar">
                                <label class="form-check-label" for="maDepMar">
                                    Martes
                                </label>
                            </div>
                        </div>
                        <div class="mb-3">

                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" value="{{ $madep->maDepMie }}"
                                    <?php echo $madep->maDepMie == 1 ? ' checked' : ''; ?> id="maDepMie" name="maDepMie">
                                <label class="form-check-label" for="maDepMie">
                                    Miercoles
                                </label>
                            </div>

                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="{{ $madep->maDepJue }}"
                                    <?php echo $madep->maDepJue == 1 ? ' checked' : ''; ?> id="maDepJue" name="maDepJue">
                                <label class="form-check-label" for="maDepJue">
                                    Jueves
                                </label>
                            </div>
                        </div>
                        <div class="mb-3">

                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" value="{{ $madep->maDepVie }}"
                                    <?php echo $madep->maDepVie == 1 ? ' checked' : ''; ?> id="maDepVie" name="maDepVie">
                                <label class="form-check-label" for="maDepVie">
                                    Viernes
                                </label>
                            </div>

                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="{{ $madep->maDepSab }}"
                                    <?php echo $madep->maDepSab == 1 ? ' checked' : ''; ?> id="maDepSab" name="maDepSab">
                                <label class="form-check-label" for="maDepSab">
                                    Sabado
                                </label>
                            </div>
                        </div>
                        <div class="mb-3">

                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" value="{{ $madep->maDepDom }}"
                                    <?php echo $madep->maDepDom == 1 ? ' checked' : ''; ?> id="maDepDom" name="maDepDom">
                                <label class="form-check-label" for="maDepDom">
                                    Domingo
                                </label>
                            </div>

                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="{{ $madep->maDepDiar }}"
                                    <?php echo $madep->maDepDiar == 1 ? ' checked' : ''; ?> id="maDepDiar" name="maDepDiar">
                                <label class="form-check-label" for="maDepDiar">
                                    Diario
                                </label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="{{ $madep->maDepedu }}"
                                    <?php echo $madep->maDepedu == 1 ? ' checked' : ''; ?> id="maDepedu" name="maDepedu">
                                <label class="form-check-label" for="maDepedu">
                                    Depto educativo
                                </label>
                            </div>
                        </div>
                        <div class="mb-3">

                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="{{ $madep->maDepbaja }}"
                                    id="maDepbaja" name="maDepbaja">
                                <label class="form-check-label" for="madepbaja">
                                    Baja
                                </label>
                            </div>
                        </div>
                        <a href="/madep" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
            <div class="card border-success mb-3" style="max-width: 36rem;">
                <div class="card-header">Datos de Cargos</div>
                <div class="card-body text-success">
                    {{-- <a href="{{ route('madep.createcar', ['maDepCdep' => $madep->maDepCdep]) }}"
                        class="btn btn-primary mb-3">CREAR NUEVO</a> --}}
                    <a class="btn btn-success text-light" data-toggle="modal" id="nuevo" data-target="#nuevoModal"
                        data-id="{{ $madep->maDepCdep }}" title="Nuevo"><i class="fas fa-plus-circle"></i></a>
                    <table id="madepc" class="table table-striped table-bordered shadow-lg mt-4" style="width:100%">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th scope="col">Cargos</th>
                                <th scope="col">Descripcion</th>
                                <th scope="col">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @isset($datacars)
                                @foreach ($datacars as $m)
                                    <tr>
                                        <td> {{ $m->maCarNom }}</td>
                                        <td> {{ $m->maCarDesc }}</td>
                                        <td>
                                            <form action="{{ route('madep.destroycar', $m->maCarCcar) }}" method="POST"
                                                class="form-delete" id="form-delete" name="form-delete">
                                                <a class="btn btn-success text-light" data-toggle="modal" id="editar"
                                                    data-target="#editarModal" data-id="{{ $m->maCarCcar }}"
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
        <!--medium modal nuevo cargo-->
        <div class="modal fade" id="nuevoModal" tabindex="-1" role="dialog" aria-labelledby="mediumModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3>NUEVO CARGO</h3>
                        <button type="button" class="close" data-dismiss="modal" aria-label="close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" id="mediumBody">
                        <div>
                            <!---the result to be displayed apply here--->
                            <div class="box box-success">
                                <form action="/madep/storecar" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="" class="form-label">Departamento</label>
                                        <select id="maCarCdep" name="maCarCdep" class="maCarCdep form-control" tabindex="1">
                                            <option>-- Escoja un departamento/ministerio/comision --</option>
                                            @foreach ($deptos as $c)
                                                <option value="{{ $c['maDepCdep'] }}">{{ $c['maDepNdep'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="" class="form-label">Nombre de cargo</label>
                                        <input id="maCarNom" name="maCarNom" type="text" class="form-control"
                                            tabindex="2">
                                    </div>
                                    <div class="mb-3">
                                        <label for="" class="form-label">Descripcion de cargo</label>
                                        <input id="maCarDesc" name="maCarDesc" type="text" class="form-control"
                                            tabindex="3">
                                    </div>

                                    <div class="mb-3">
                                        <label for="" class="form-label">Tipos de lideres</label>
                                        <select id="maCarAct" name="maCarAct" class="maCarAct form-control" tabindex="4">
                                            <option>--Escoja un tipos de lideres --</option>
                                            @foreach ($tlideres as $l)
                                                <option value="{{ $l['maTlidCod'] }}">{{ $l['maTlidNom'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="" id="maCarBaja"
                                                name="maCarBaja" tabindex="5">
                                            <label class="form-check-label" for="maCarBaja">
                                                Baja
                                            </label>
                                        </div>
                                    </div>

                                    <a href="/madep/{{ $madep->maDepCdep }}/edit" class="btn btn-secondary"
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
                        <h3>ACTUALIZAR UN CARGO</h3>
                        <button type="button" class="close" data-dismiss="modal" aria-label="close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" id="mediumBody">
                        <div>
                            <!---the result to be displayed apply here--->
                            <div class="box box-success">
                                <form action="/madep/updatecar/{{ $m->maCarCcar ?? ' ' }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="mb-3">
                                        <label for="" class="form-label">Codigo de cargo</label>
                                        <input id="lmaCarCcar" name="lmaCarCcar" type="text" class="form-control"
                                            tabindex="2">
                                    </div>
                                    <div class="mb-3">
                                        <label for="" class="form-label">Departamento</label>
                                        <select id="lmaCarCdep" name="lmaCarCdep" class="lmaCarCdep form-control"
                                            tabindex="1">
                                            @foreach ($deptos as $c)
                                                <option value="{{ $c['maDepCdep'] }}">{{ $c['maDepNdep'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="" class="form-label">Nombre de cargo</label>
                                        <input id="lmaCarNom" name="lmaCarNom" type="text" class="form-control"
                                            tabindex="2">
                                    </div>
                                    <div class="mb-3">
                                        <label for="" class="form-label">Descripcion de cargo</label>
                                        <input id="lmaCarDesc" name="lmaCarDesc" type="text" class="form-control"
                                            tabindex="3">
                                    </div>

                                    <div class="mb-3">
                                        <label for="" class="form-label">Tipos de lideres</label>
                                        <select id="lmaCarAct" name="lmaCarAct" class="lmaCarAct form-control"
                                            tabindex="4">
                                            @foreach ($tlideres as $l)
                                                <option value="{{ $l['maTlidCod'] }}">{{ $l['maTlidNom'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="lmaCarBaja" tabindex="5">
                                            <label class="form-check-label" for="lmaCarBaja">
                                                Baja
                                            </label>
                                        </div>
                                    </div>

                                    <a href="/madep/{{ $madep->maDepCdep }}/edit" class="btn btn-secondary">Cancelar</a>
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
    @stop

    @section('js')

        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        @if (session('createdcar') == 'ok')
            <script>
                Swal.fire(
                    'Creado!',
                    'Registro de cargo creado correctamente...!',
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
                    title: 'Cargo actualizado, correctamente...!',
                    showConfirmButton: false,
                    timer: 1500
                })
            </script>
        @endif
        @if (session('deletedcar') == 'ok')
            <script>
                Swal.fire(
                    'Eliminado!',
                    'Registro de cargo eliminado permanentemente.',
                    'success'
                )
            </script>
        @endif
        <script type="text/javascript">
            $(document).ready(function() {
                $('.mdMieCfam').select2()

                $('#madepc').DataTable({
                    "lengthMenu": [
                        [5, 10, 50, -1],
                        [5, 10, 50, "All"]
                    ]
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
                $('#maCarCcar').val(id);
                //             var cod = $('#mdMieCmie').val();
                // alert(cod);
                $.ajax({
                    url: "{{ route('edit_car') }}",
                    data: "id=" + id + "&_token={{ csrf_token() }}",
                    dataType: "json",
                    method: "POST",
                    success: function(result) {
                        console.log(result);
                        $('#lmaCarCcar').val(result.maCarCcar);
                        $('#lmaCarCdep').val(result.maCarCdep);
                        $('#lmaCarNom').val(result.maCarNom);
                        $('#lmaCarDesc').val(result.maCarDesc);
                        $('#lmaCarAct').val(result.maCarAct);
                        $('#lmaCarBaja').val(result.maCarBaja);
                    },
                    fail: function() {},
                    beforeSend: function() {}
                });
            });
            $(document).on('click', '#nuevo', function(event) {
                event.preventDefault();
                // let href = $(this).attr('data-attr');
                var id = $(this).data('id');
                $('#maCarCdep').val(id);

            });
        </script>
    @stop
