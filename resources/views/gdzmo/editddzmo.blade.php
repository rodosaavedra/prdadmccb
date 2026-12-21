@extends('adminlte::page')

@section('title', 'Administrador')

@section('content_header')
    <h1>Historial de diezmos de la gestion</h1>
@stop

@section('content')
    <a href="{{ route('gdzmo.index') }}" class="btn btn-primary mb-3">CREAR</a>
    <a class="btn btn-success text-light" data-toggle="modal" id="nuevo" data-target="#nuevoModalLid"
        data-id="{{ $nro_dzmo }}" title="Nuevo cargo"><i class="fas fa-plus-circle"></i></a>
    <div class="row">
        <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">
            <div class="card border-primary mb-3" style="max-width: 36rem;">
                <div class="card-header text-primary">Detalle de aportes por diezmos</div>
                <div class="card-body text-primary">
                    @php
                        if (!function_exists('obtenerNombreMes')) {
                            function obtenerNombreMes($numeroMes)
                            {
                                $nombresMeses = [
                                    1 => 'Enero',
                                    2 => 'Febrero',
                                    3 => 'Marzo',
                                    4 => 'Abril',
                                    5 => 'Mayo',
                                    6 => 'Junio',
                                    7 => 'Julio',
                                    8 => 'Agosto',
                                    9 => 'Septiembre',
                                    10 => 'Octubre',
                                    11 => 'Noviembre',
                                    12 => 'Diciembre',
                                ];

                                if ($numeroMes >= 1 && $numeroMes <= 12) {
                                    return $nombresMeses[$numeroMes];
                                } else {
                                    return 'Mes no válido';
                                }
                            }
                        }
                    @endphp

                    <table id="ddzmo" class="table table-striped table-bordered shadow-lg mt-4" style="width:100%">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Mes</th>
                                <th scope="col">1ro</th>
                                <th scope="col">2do</th>
                                <th scope="col">3er</th>
                                <th scope="col">4to</th>
                                <th scope="col">5to</th>
                                <th scope="col">Total</th>
                                {{--    <th scope="col">Acciones</th> --}}
                            </tr>
                        </thead>
                        <tbody>
                            @isset($ddzmos)
                                @foreach ($ddzmos as $key => $ddzmo)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ obtenerNombreMes($ddzmo->mes) }}</td>
                                        <td>{{ $ddzmo->pri }}</td>
                                        <td>{{ $ddzmo->sec }}</td>
                                        <td>{{ $ddzmo->ter }}</td>
                                        <td>{{ $ddzmo->cua }}</td>
                                        <td>{{ $ddzmo->qui }}</td>
                                        <td>{{ $ddzmo->total }}</td>
                                        {{--             <td>
                                        <form action="{{ route ('ddzmo.destroydlle',$ddzmo->id)}}" method="POST" class="form-delete">
                                            <a href="/ddzmo/{{ $ddzmo->id}}/edit" class="btn btn-info"><i
                                                class='fa fa-edit'></i></a>
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger"><i
                                                class='fa fa-trash'></i></button>
                                            </form>
                                        </td> --}}
                                    </tr>
                                @endforeach
                            @endisset
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!--medium modal liderazgo-->
    <div class="modal fade" id="nuevoModalLid" tabindex="-1" role="dialog" aria-labelledby="mediumModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>Agregar meses faltantes a diezmeros</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="mediumBody">
                    <div>
                        <!---the result to be displayed apply here- /mdmie/storecar-->
                        <div class="box box-success">
                            <form action="{{ route('gdzmo.storedd') }}" method="POST">
                                @csrf
                                <input class="form-check-input" type="hidden" value="{{ $nro_dzmo }}" id="id_dzmo"
                                    name="id_dzmo">
                                <input class="form-check-input" type="hidden" value="{{ $cod_dzmo }}" id="nro_dzmo"
                                    name="nro_dzmo">
                                <div class="row">
                                    <div class="col-sm-6 col-xs-6">
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input ene" type="checkbox" value=""
                                                    id="ene" name="ene">
                                                <label class="form-check-label" for="ene">
                                                    Enero
                                                </label>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input feb" type="checkbox" value=""
                                                    id="feb" name="feb">
                                                <label class="form-check-label" for="feb">
                                                    Febrero
                                                </label>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input mar" type="checkbox" value=""
                                                    id="mar" name="mar">
                                                <label class="form-check-label" for="mar">
                                                    Marzo
                                                </label>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input abr" type="checkbox" value=""
                                                    id="abr" name="abr">
                                                <label class="form-check-label" for="abr">
                                                    Abril
                                                </label>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input may" type="checkbox" value=""
                                                    id="may" name="may">
                                                <label class="form-check-label" for="may">
                                                    Mayo
                                                </label>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input jun" type="checkbox" value=""
                                                    id="jun" name="jun">
                                                <label class="form-check-label" for="jun">
                                                    Junio
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-xs-6">
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input jul" type="checkbox" value=""
                                                    id="jul" name="jul">
                                                <label class="form-check-label" for="jul">
                                                    Julio
                                                </label>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input ago" type="checkbox" value=""
                                                    id="ago" name="ago">
                                                <label class="form-check-label" for="ago">
                                                    Agosto
                                                </label>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input sep" type="checkbox" value=""
                                                    id="sep" name="sep">
                                                <label class="form-check-label" for="sep">
                                                    Septiembre
                                                </label>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input oct" type="checkbox" value=""
                                                    id="oct" name="oct">
                                                <label class="form-check-label" for="oct">
                                                    Octubre
                                                </label>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input nov" type="checkbox" value=""
                                                    id="nov" name="nov">
                                                <label class="form-check-label" for="nov">
                                                    Noviembre
                                                </label>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input dic" type="checkbox" value=""
                                                    id="dic" name="dic">
                                                <label class="form-check-label" for="dic">
                                                    Diciembre
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <a href="" class="btn btn-secondary" tabindex="6">Cancelar</a>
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
            $('#ddzmo').DataTable({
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
