@extends('adminlte::page')

@section('title', 'Administrador')

@section('content_header')
    <h5>MANTENIMIENTO DE LIDERES POR DEPARTAMENTOS</h5>
@stop

@section('content')
    <div class="row">
        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
            <div class="card border-primary mb-3" style="max-width: 36rem;">
                <div class="card-header">Departamento/Ministerio/Comision</div>
                <div class="card-body text-primary">
                    <form action="/mdlid/updatedep/{{ $madep->maDepCdep }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="" class="form-label">Código</label>
                            <input id="maDepCdep" name="maDepCdep" type="text" class="form-control" tabindex="1"
                                value="{{ $madep->maDepCdep }}" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Nombre</label>
                            <input id="maDepNdep" name="maDepNdep" type="text" class="form-control" tabindex="2"
                                value="{{ $madep->maDepNdep }}">
                        </div>
                        <p class="md:space-x-1 space-y-1 md:space-y-0 mb-4">
                            <button class="btn btn-default" type="button" data-bs-toggle="collapse"
                                data-bs-target=".multi-collapse" aria-expanded="false"
                                aria-controls="multiCollapseExample1"><i class="fas fa-plus-circle"></i> Datos del
                                Departamento</button>
                        </p>
                        <div class="row">
                            <div class="col">
                                <div class="collapse multi-collapse" id="multiCollapseExample1">
                                    <div class="card card-body">
                                        <div class="mb-3">
                                            <label for="" class="form-label">Cantidad</label>
                                            <input id="maDepCant" name="maDepCant" type="text" class="form-control"
                                                tabindex="3" value="{{ $madep->maDepCant }}">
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
                                            <input id="maDepFini" name="maDepFini" type="date" class="form-control"
                                                tabindex="4" value="{{ $madep->maDepFini }}">
                                        </div>

                                        <div class="mb-3">
                                            <label for="" class="form-label">Observaciones:</label>

                                            <textarea id="maDepObs" name="maDepObs" class="form-control" aria-label="Notas">"{{ $madep->maDepObs }}"</textarea>
                                        </div>

                                        <div class="mb-3">

                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox"
                                                    value="{{ $madep->maDepLun }}" <?php echo $madep->maDepLun == 1 ? ' checked' : ''; ?> id="maDepLun"
                                                    name="maDepLun">
                                                <label class="form-check-label" for="maDepLun">
                                                    Lunes
                                                </label>
                                            </div>

                                        </div>
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                    value="{{ $madep->maDepMar }}" <?php echo $madep->maDepMar == 1 ? ' checked' : ''; ?> id="maDepMar"
                                                    name="maDepMar">
                                                <label class="form-check-label" for="maDepMar">
                                                    Martes
                                                </label>
                                            </div>
                                        </div>
                                        <div class="mb-3">

                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox"
                                                    value="{{ $madep->maDepMie }}" <?php echo $madep->maDepMie == 1 ? ' checked' : ''; ?> id="maDepMie"
                                                    name="maDepMie">
                                                <label class="form-check-label" for="maDepMie">
                                                    Miercoles
                                                </label>
                                            </div>

                                        </div>
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                    value="{{ $madep->maDepJue }}" <?php echo $madep->maDepJue == 1 ? ' checked' : ''; ?> id="maDepJue"
                                                    name="maDepJue">
                                                <label class="form-check-label" for="maDepJue">
                                                    Jueves
                                                </label>
                                            </div>
                                        </div>
                                        <div class="mb-3">

                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox"
                                                    value="{{ $madep->maDepVie }}" <?php echo $madep->maDepVie == 1 ? ' checked' : ''; ?> id="maDepVie"
                                                    name="maDepVie">
                                                <label class="form-check-label" for="maDepVie">
                                                    Viernes
                                                </label>
                                            </div>

                                        </div>
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                    value="{{ $madep->maDepSab }}" <?php echo $madep->maDepSab == 1 ? ' checked' : ''; ?> id="maDepSab"
                                                    name="maDepSab">
                                                <label class="form-check-label" for="maDepSab">
                                                    Sabado
                                                </label>
                                            </div>
                                        </div>
                                        <div class="mb-3">

                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox"
                                                    value="{{ $madep->maDepDom }}" <?php echo $madep->maDepDom == 1 ? ' checked' : ''; ?> id="maDepDom"
                                                    name="maDepDom">
                                                <label class="form-check-label" for="maDepDom">
                                                    Domingo
                                                </label>
                                            </div>

                                        </div>
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                    value="{{ $madep->maDepDiar }}" <?php echo $madep->maDepDiar == 1 ? ' checked' : ''; ?> id="maDepDiar"
                                                    name="maDepDiar">
                                                <label class="form-check-label" for="maDepDiar">
                                                    Diario
                                                </label>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                    value="{{ $madep->maDepedu }}" <?php echo $madep->maDepedu == 1 ? ' checked' : ''; ?> id="maDepedu"
                                                    name="maDepedu">
                                                <label class="form-check-label" for="maDepedu">
                                                    Depto educativo
                                                </label>
                                            </div>
                                        </div>
                                        <div class="mb-3">

                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                    value="{{ $madep->maDepbaja }}" <?php echo $madep->maDepbaja == 1 ? ' checked' : ''; ?> id="maDepbaja"
                                                    name="maDepbaja">
                                                <label class="form-check-label" for="madepbaja">
                                                    Baja
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <a href="/mdlid" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
            <div class="card border-success mb-3" style="max-width: 36rem;">
                <div class="card-header">Datos de Lideres</div>
                <div class="card-body text-success">
                    <a href="{{ route('mdlid.create', ['maDepCdep' => $madep->maDepCdep]) }}"
                        class="btn btn-primary text-light" title="Crear nuevo lider"><i class="fas fa-plus-circle"></i></a>
                    <a class="btn btn-success text-light" data-toggle="modal" id="nuevo" data-target="#nuevoModal"
                        data-id="{{ $madep->maDepCdep }}" title="Nuevo"><i class="fas fa-plus-circle"></i></a>

                    <table id="mdlidedit" class="table table-striped table-bordered shadow-lg mt-4" style="width:100%">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th scope="col">Lider</th>
                                <th scope="col">Cargo</th>
                                <th scope="col">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @isset($datalids)
                                @foreach ($datalids as $m)
                                    <tr>
                                        <td> {{ $m->lider }}</td>
                                        <td> {{ $m->cargo }}</td>
                                        <td>
                                            <form action="{{ route('mdlid.destroy', $m->mdLidClid, $madep->maDepCdep) }}"
                                                method="POST" class="form-deleted" id="form-deleted" name="form-deleted">
                                                <a class="btn btn-success text-light" data-toggle="modal" id="editar"
                                                    data-target="#editarModal" data-id="{{ $m->mdLidClid }}"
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
                                            <input class="form-check-input mdLidActi" type="checkbox" value=""
                                                id="mdLidActi" name="mdLidActi">
                                            <label class="form-check-label" for="mdLidActi">
                                                Activo
                                            </label>
                                        </div>
                                    </div>
                                    <a href="/mdlid/{{ $madep->maDepCdep }}/edit" class="btn btn-secondary"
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
                        <h3>Actualizar asignacion de cargo</h3>
                        <button type="button" class="close" data-dismiss="modal" aria-label="close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" id="mediumBody">
                        <div>
                            <!---the result to be displayed apply here--->
                            <div class="box box-success">
                                <form action="/mdlid/updatelid/{{ $m->mdLidClid ?? '' }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="mb-3">
                                        <label for="" class="form-label">Codigo</label>
                                        <input id="lmdLidClid" name="lmdLidClid" type="text" class="form-control"
                                            tabindex="3" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label for="" class="form-label">Lider</label>
                                        <select class="lmdLidCmie form-control" name="lmdLidCmie" id="lmdLidCmie">
                                            @foreach ($lider as $f)
                                                <option value="{{ $f['mdMieCmie'] }}">{{ $f['mdMieNmie'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="" class="form-label">Departamento/ministerio/comision</label>
                                        <select class="ldeptos form-control" name="ldeptos" id="ldeptos">
                                            <option>--Escoja un departamento --</option>
                                            @foreach ($deptos as $d)
                                                <option value="{{ $d['maDepCdep'] }}">{{ $d['maDepNdep'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="" class="form-label">Cargo / comision</label>
                                        <select class="lmdLidCcar form-control" name="lmdLidCcar" id="lmdLidCcar">

                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="" class="form-label">Curso/grupo</label>
                                        <input id="lmdLidCurGrp" name="lmdLidCurGrp" type="text" class="form-control"
                                            tabindex="3">
                                    </div>
                                    <div class="mb-3">
                                        <label for="" class="form-label">Gestion</label>
                                        <select class="lmdLidGst form-control" name="lmdLidGst" id="lmdLidGst">
                                            <option>--Escoja gestion activa --</option>
                                            @foreach ($gestion as $g)
                                                <option value="{{ $g['id'] }}">{{ $g['id'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="" class="form-label">Observaciones:</label>

                                        <textarea id="lmdLidNotas" name="lmdLidNotas" class="form-control" aria-label="Notas"></textarea>
                                    </div>
                                    <div class="mb-3">

                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" value="" id="lmdLidBaja"
                                                name="lmdLidBaja">
                                            <label class="form-check-label" for="lmdLidBaja">
                                                Baja
                                            </label>
                                        </div>

                                    </div>
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input lmdLidActi" type="checkbox" value=""
                                                id="lmdLidActi" name="lmdLidActi">
                                            <label class="form-check-label" for="lmdLidActi">
                                                Activo
                                            </label>
                                        </div>
                                    </div>
                                    <a href="/mdlid/{{ $madep->maDepCdep }}/edit" class="btn btn-secondary">Cancelar</a>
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
    @stop

    @section('js')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
                    title: 'Familia actualizada, correctamente...!',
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
                    title: 'Registro de lider actualizado, correctamente...!',
                    showConfirmButton: false,
                    timer: 1500
                })
            </script>
        @endif
        @if (session('updatedep') == 'ok')
            <script>
                Swal.fire({
                    position: 'center',
                    icon: 'success',
                    title: 'Departamento actualizado, correctamente...!',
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
                    'danger'
                )
            </script>
        @endif
        <script type="text/javascript">
            $(document).ready(function() {

               $('#mdlidedit').DataTable({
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
            $(document).on('submit', '#form-deleted', function(e) {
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
                $('#lmdLidCmie').val(id);
                //             var cod = $('#mdMieCmie').val();
                // alert(cod);
                $.ajax({
                    url: "{{ route('edit_lid') }}",
                    data: "id=" + id + "&_token={{ csrf_token() }}",
                    dataType: "json",
                    method: "POST",
                    success: function(result) {
                        console.log(result);
                        cargos(result.maDepCdep);
                        $('#lmdLidClid').val(result.mdLidClid);
                        $('#lmdLidCmie').val(result.mdLidCmie);
                        //$('#lmdLidCcar').val(result.mdLidCcar);
                        $('#lmdLidGst').val(result.mdLidGst);
                        $('#lmdLidCurGrp').val(result.mdLidCurGrp);
                        $('#ldeptos').val(result.maDepCdep);
                        $('#lmdLidNotas').val(result.mdLidNotas);
                        if (result.mdLidActi = 1) {
                            $("#lmdLidActi").prop("checked", true);
                        } else {
                            $("#lmdLidActi").prop("checked", false);
                        }
                        // if (result.mdLidBaja = 1) {
                        //     $("#lmdLidBaja").prop("checked", true);
                        // } else {
                        //     $("#lmdLidBaja").prop("checked", false);
                        // }
                        //$('#lmdLidBaja').val(result.mdLidBaja);
                        // $('#lmdLidActi').val(result.mdLidActi);
                        // $('#lmdLidCcar').val(result.cargo);
                        $('#lmdLidCcar').val(result.mdLidCcar);
                    },
                    fail: function() {},
                    beforeSend: function() {}
                });
            });
            $(document).on('click', '#nuevo', function(event) {
                event.preventDefault();
                // let href = $(this).attr('data-attr');
                var id = $(this).data('id');
                $('#mdLidCcar').val(id);

            });

            function cargos(coddep) {
                var id = coddep;
                $.get('{{ url('get_Cargos') }}/' + id, function(data) {
                    console.log('codigo seleccion depto ', id);
                    console.log('respuesta: ', data);
                    $('#lmdLidCcar').empty();
                    $.each(data, function(index, value) {
                        $("#lmdLidCcar").append('<option value="' + value.maCarCcar + '">' +
                            value.maCarNom + '</option>');
                    });

                });
            }
            $(document).ready(function() {
                // $('.mdLidCmie').select2()
                // $('.deptos').select2()

                $('#ldeptos').on('change', function(e) {
                    var id = e.target.value;
                    cargos(id);
                    /*    $.get('{{ url('get_Cargos') }}/' + id, function(data) {
                           console.log('codigo seleccion depto ', id);
                           console.log('respuesta: ', data);
                           $('#lmdLidCcar').empty();
                           $.each(data, function(index, value) {
                               $("#lmdLidCcar").append('<option value="' + value.maCarCcar + '">' +
                                   value.maCarNom + '</option>');
                           });

                       }); */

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
                $('#mdLidActi').change(function() {
                    if ($('#mdLidActi').is(':checked')) {

                        $('#mdLidActi').val("1");
                        console.log("POS 1");
                    } else {

                        $('#mdLidActi').val("0");
                        console.log("POS 0");
                    }
                });
                $('#mdLidBaja').change(function() {
                    if ($('#mdLidBaja').is(':checked')) {

                        $('#mdLidBaja').val("1");
                        console.log("POS 1");
                    } else {

                        $('#mdLidBaja').val("0");
                        console.log("POS 0");
                    }
                });
            });
        </script>
    @stop
