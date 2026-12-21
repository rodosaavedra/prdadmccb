@extends('adminlte::page')

@section('title', 'Administrador')

@section('content_header')
    <h5>MANTENIMIENTO DE MEMBRESIA POR GRUPO FAMILIAR</h5>
@stop

@section('content')
    <div class="row">
        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
            <div class="card border-primary mb-3" style="max-width: 36rem;">
                <div class="card-header text-warning">Descripcion Grupo Familiar</div>
                <div class="card-body text-warning">
                    <form action="/mggrpmie/{{ $mggrp->mgGrpId ?? ' ' }}" method="POST">
                        @csrf
                        @method('PUT')
                            <input id="mgGrpId" name="mgGrpId" type="hidden" class="form-control" tabindex="1"
                                value="{{ $mggrp->mgGrpId ?? ' ' }}" readonly>
                        <div class="mb-3">
                            <label for="" class="form-label">Grupo Familiar</label>
                            <input id="mgGrpNomb" name="mgGrpNomb" type="text" class="form-control" tabindex="2"
                                value="{{ $mggrp->mgGrpNomb ?? ' ' }}" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Lider</label>
                            <input id="mgGrpLider" name="mgGrpLider" type="text" class="form-control" tabindex="6"
                                value="{{ $mggrp->mgGrpLider }}">
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Anfitrion</label>
                            <input id="mgGrpAnf" name="mgGrpAnf" type="text" class="form-control" tabindex="7"
                                value="{{ $mggrp->mgGrpAnf }}">
                        </div>
                        <p class="md:space-x-1 space-y-1 md:space-y-0 mb-4">
                            <button class="btn btn-default" type="button" data-bs-toggle="collapse"
                                data-bs-target=".multi-collapse" aria-expanded="false"
                                aria-controls="multiCollapseExample2"><i class="fas fa-plus-circle"></i> Datos del Grupo</button>
                        </p>
                        <div class="row">
                            <div class="col">
                                <div class="collapse multi-collapse" id="multiCollapseExample2">
                                    <div class="card card-body">
                                        <div class="mb-3">
                                            <label for="" class="form-label">Direccion del grupo</label>
                                            <input id="mgGrpDir" name="mgGrpDir" type="text" class="form-control" tabindex="8"
                                                value="{{ $mggrp->mgGrpDir }}">
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Dias Reunion</label>
                                            <select name="mgGrpDiasReu" id="mgGrpDiasReu" class="form-control"
                                                tabindex="13">
                                                <option value="{{ $mggrp->mgGrpDiasReu }}">{{ $mggrp->mgGrpDiasReu }}
                                                </option>
                                                <option value="LUNES">LUNES</option>
                                                <option value="MARTES">MARTES</option>
                                                <option value="MIERCOLES">MIERCOLES</option>
                                                <option value="JUEVES">JUEVES</option>
                                                <option value="VIERNES">VIERNES</option>
                                                <option value="SABADOS">SABADOS</option>
                                                <option value="DOMINGOS">DOMINGOS</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Horario de reunion</label>
                                            <input id="mgGrpHrasReu" name="mgGrpHrasReu" type="time" class="form-control"
                                                tabindex="14" value="{{ $mggrp->mgGrpHrasReu }}">
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Frecuencia de reunion</label>
                                            <select name="mgGrpFreReu" id="mgGrpFreReu" class="form-control"
                                                tabindex="15">
                                                <option value="{{ $mggrp->mgGrpFreReu }}">{{ $mggrp->mgGrpFreReu }}
                                                </option>
                                                <option value="DIARIO">DIARIO</option>
                                                <option value="SEMANAL">SEMANAL</option>
                                                <option value="QUINCENAL">QUINCENAL</option>
                                                <option value="MENSUAL">MENSUAL</option>
                                                <option value="FIN DE SEMANA">FIN DE SEMANA</option>
                                                <option value="DOMINGOS">DOMINGOS</option>
                                                <option value="SABADOS">SABADOS</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Tipo de grupo</label>
                                            <select name="mgGrpTiGrp" id="mgGrpTiGrp" class="form-control" tabindex="16">
                                                <option value="{{ $mggrp->mgGrpTiGrp }}">{{ $mggrp->mgGrpTiGrp }}
                                                </option>
                                                <option value="FAMILIAR">FAMILIAR</option>
                                                <option value="NIÑOS">NIÑOS</option>
                                                <option value="JOVENES">JOVENES</option>
                                                <option value="MAYORES">MAYORES</option>
                                                <option value="CASADOS">CASADOS</option>
                                                <option value="SOLTEROS">SOLTEROS</option>
                                                <option value="ADOLECENTES">ADOLECENTES</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                    value="{{ $mggrp->mgGrpStatus }}" <?php echo $mggrp->mgGrpStatus == 1 ? ' checked' : ''; ?>
                                                    id="mgGrpStatus" name="mgGrpStatus" tabindex="17">
                                                <label class="form-check-label" for="mgGrpStatus">
                                                    Activo
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <a href="/mggrpmie" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-warning text-light" tabindex="3">Guardar</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
            <div class="card border-primary mb-3" style="max-width: 36rem;">
                <div class="card-header text-success">Agregar Nueva Membresia</div>
                <div class="card-body text-success">
                    <form action="/mggrpmie/storemie" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="" class="form-label">Código de filigresia</label>
                            <input id="mgGrpMieCgrp" name="mgGrpMieCgrp" type="hidden"
                                value="{{ $mggrp->mgGrpId ?? ' ' }}" tabindex="1">
                            <select name="mgGrpMieCmie" id="mgGrpMieCmie" class="mgGrpMieCmie form-control" tabindex="2">
                                <option>--Escoja un nombre de la membresia --</option>
                                @foreach ($miembros as $c)
                                    <option value="{{ $c['mdMieCmie'] }}">{{ $c['mdMieNmie'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Tipo de membresia</label>
                            <select class="mgGrpMieCargo form-control" name="mgGrpMieCargo" id="mgGrpMieCargo">
                                <option>-- Seleccione tipo de membresia --</option>
                                @foreach ($cargos as $f)
                                    <option value="{{ $f['maCarNom'] }}">{{ $f['maCarNom'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Clasificacion</label>
                            <select name="mgGrpMieClas" id="mgGrpMieClas" class="form-control">
                                <option>-- Seleccione estado de membresia --</option>
                                @foreach ($clasificacion as $clas)
                                    <option value="{{ $clas['maTMieNomTM'] }}">
                                        {{ $clas['maTMieNomTM'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <p class="md:space-x-1 space-y-1 md:space-y-0 mb-4">
                            <button class="btn btn-default" type="button" data-bs-toggle="collapse"
                                data-bs-target=".multi-collapse" aria-expanded="false"
                                aria-controls="multiCollapseExample1"><i class="fas fa-plus-circle"></i> Datos de membresia</button>
                        </p>
                        <div class="row">
                            <div class="col">
                                <div class="collapse multi-collapse" id="multiCollapseExample1">
                                    <div class="card card-body">
                                        <div class="mb-3">
                                            <label for="" class="form-label">Nombre</label>
                                            <input id="mgGrpMieNmie" name="mgGrpMieNmie" type="text" class="form-control">
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Direccion</label>
                                            <input id="mgGrpMieDir" name="mgGrpMieDir" type="text" class="form-control">
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Telefono</label>
                                            <input id="mgGrpMieTelf" name="mgGrpMieTelf" type="text" class="form-control">
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Estado Civil</label>
                                            <select name="mgGrpMieEciv" id="mgGrpMieEciv" class="form-control">
                                                <option>-- Seleccione el estado civil --</option>
                                                <option value="SOLTERO">SOLTERO</option>
                                                <option value="SOLTERA">SOLTERA</option>
                                                <option value="CASADO">CASADO</option>
                                                <option value="CASADA">CASADA</option>
                                                <option value="VIUDO">VIUDO</option>
                                                <option value="VIUDA">VIUDA</option>
                                                <option value="SEPARADO">SEPARADO</option>
                                                <option value="DIVORCIADO">DIVORCIADO</option>
                                                <option value="CONCUBINATO">CONCUBINATO</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Fecha de Nacimiento</label>
                                            <input id="mgGrpMieFnac" name="mgGrpMieFnac" type="date" class="form-control">
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Fecha de Conversion</label>
                                            <input id="mgGrpMieFconv" name="mgGrpMieFconv" type="date"
                                                class="form-control">
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Notas:</label>

                                            <textarea id="mgGrpMieNotas" name="mgGrpMieNotas" class="form-control" aria-label="Notas"></textarea>
                                        </div>
                                        <div class="mb-3">

                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" value=""
                                                    id="mgGrpMieBauAgua" name="mgGrpMieBauAgua">
                                                <label class="form-check-label" for="mgGrpMieBauAgua">
                                                    Bautizo en agua
                                                </label>
                                            </div>

                                        </div>
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" value="" id="mgGrpMieBauES"
                                                    name="mgGrpMieBauES">
                                                <label class="form-check-label" for="mgGrpMieBauES">
                                                    Bautizo en Espiritu
                                                </label>
                                            </div>
                                        </div>
                                        <div class="mb-3">

                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" value="" id="mgGrpMieBaja"
                                                    name="mgGrpMieBaja">
                                                <label class="form-check-label" for="mgGrpMieBaja">
                                                    Baja
                                                </label>
                                            </div>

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
                <div class="card-header text-primary">Detalle de Membresia por Grupos</div>
                <div class="card-body text-primary">
                    {{-- <a href="{{ route('madep.createcar', ['maDepCdep' => $madep->maDepCdep]) }}"
                        class="btn btn-primary mb-3">CREAR NUEVO</a> --}}
                    <?php $cont = 0; ?>
                    {{-- <a class="btn btn-primary text-light" data-toggle="modal" id="nuevo" data-target="#nuevoModal"
                        data-id="{{ $mggrp->mgGrpId ?? ' ' }}" title="Nuevo"><i class="fas fa-plus-circle"></i></a> --}}
<div class="table-responsive">
                    <table id="madepc" class="table table-striped table-bordered shadow-lg mt-4 madepc" style="width:100%">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th scope="col">No</th>
                                <th scope="col">Id Memb.</th>
                                <th scope="col">Grupo</th>
                                <th scope="col">Cod Membresia</th>
                                <th scope="col">Cargos</th>
                                <th scope="col">Membresia</th>
                                <th scope="col">Clasificacion</th>
                                <th scope="col">Baja</th>
                                <th scope="col">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @isset($mggrpmie)
                                @foreach ($mggrpmie as $m)
                                    <?php $cont++; ?>
                                    <tr>
                                        <td> {{ $cont }}</td>
                                        <td> {{ $m->id }}</td>
                                        <td>{{ $m->grupo }}</td>
                                        <td>{{ $m->mgGrpMieCmie }}</td>
                                        <td>{{ $m->mgGrpMieCargo }}</td>
                                        <td>{{ $m->mgGrpMieNmie }}</td>
                                        <td>{{ $m->mgGrpMieClas }}</td>
                                        <td>{{ $m->mgGrpMieBaja }}</td>
                                        <td>
                                            <form action="{{ route('mggrpmie.destroymie', $m->id) }}" method="POST"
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
                                        <option>--Escoja un grupo--</option>
                                        @foreach ($grupos as $c)
                                            <option value="{{ $c['mgGrpId'] }}">{{ $c['mgGrpNomb'] }}</option>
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
                                    <label for="" class="form-label">Tipo de membresia</label>
                                    <select class="mgGrpMieCargo form-control" name="mgGrpMieCargo" id="mgGrpMieCargo">
                                        <option>-- Seleccione tipo de membresia --</option>
                                        @foreach ($cargos as $f)
                                            <option value="{{ $f['maCarNom'] }}">{{ $f['maCarNom'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Clasificacion</label>
                                    <select name="mgGrpMieClas" id="mgGrpMieClas" class="form-control">
                                        <option>-- Seleccione estado de membresia --</option>
                                        @foreach ($clasificacion as $clas)
                                            <option value="{{ $clas['maTMieNomTM'] }}">{{ $clas['maTMieNomTM'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Nombre</label>
                                    <input id="mgGrpMieNmie" name="mgGrpMieNmie" type="text" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Direccion</label>
                                    <input id="mgGrpMieDir" name="mgGrpMieDir" type="text" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Telefono</label>
                                    <input id="mgGrpMieTelf" name="mgGrpMieTelf" type="text" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Estado Civil</label>
                                    <select name="mgGrpMieEciv" id="mgGrpMieEciv" class="form-control">
                                        <option>-- Seleccione el estado civil --</option>
                                        <option value="SOLTERO">SOLTERO</option>
                                        <option value="SOLTERA">SOLTERA</option>
                                        <option value="CASADO">CASADO</option>
                                        <option value="CASADA">CASADA</option>
                                        <option value="VIUDO">VIUDO</option>
                                        <option value="VIUDA">VIUDA</option>
                                        <option value="SEPARADO">SEPARADO</option>
                                        <option value="DIVORCIADO">DIVORCIADO</option>
                                        <option value="CONCUBINATO">CONCUBINATO</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="" class="form-label">Fecha de Nacimiento</label>
                                    <input id="mgGrpMieFnac" name="mgGrpMieFnac" type="date" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Fecha de Conversion</label>
                                    <input id="mgGrpMieFconv" name="mgGrpMieFconv" type="date" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Notas:</label>
                                    <textarea id="mgGrpMieNotas" name="mgGrpMieNotas" class="form-control" aria-label="Notas"></textarea>
                                </div>
                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" value="" id="mgGrpMieBauAgua"
                                            name="mgGrpMieBauAgua">
                                        <label class="form-check-label" for="mgGrpMieBauAgua">
                                            Bautizo en agua
                                        </label>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="" id="mgGrpMieBauES"
                                            name="mgGrpMieBauES">
                                        <label class="form-check-label" for="mgGrpMieBauES">
                                            Bautizo en Espiritu
                                        </label>
                                    </div>
                                </div>
                                <div class="mb-3">

                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="" id="mgGrpMieBaja"
                                            name="mgGrpMieBaja">
                                        <label class="form-check-label" for="mgGrpMieBaja">
                                            Baja
                                        </label>
                                    </div>
                                </div>

                                <a href="/mggrpmie/{{ $mggrp->mgGrpId ?? ' ' }}/edit" class="btn btn-secondary"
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
                            <form action="/mggrpmie/updatemie/{{ $m->id ?? ' ' }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="mb-3">
                                    <label for="" class="form-label">Código</label>
                                    <input id="lid" name="lid" type="text" class="form-control"
                                        value="{{ $m->id ?? ' ' }}" readonly>
                                </div>
                                <div class="mb-3">
                                    {{-- <label for="" class="form-label">Código grupo</label> --}}
                                    <input id="lmgGrpMieCgrp" name="lmgGrpMieCgrp" type="hidden" class="form-control"
                                        value="{{ $m->mgGrpMieCgrp ?? ' '}}">
                                </div>
                                <div class="mb-3">
                                    {{-- <label for="" class="form-label">Código de filigresia</label> --}}
                                    <input id="lmgGrpMieCmie" name="lmgGrpMieCmie" type="hidden" class="form-control"
                                        value="{{ $m->mgGrpMieCmie ?? ' '}}">
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Nombre</label>
                                    <input id="lmgGrpMieNmie" name="lmgGrpMieNmie" type="text" class="form-control"
                                        value="{{ $m->mgGrpMieNmie ?? ' '}}" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Cargos</label>
                                    <select class="lmgGrpMieCargo form-control" name="lmgGrpMieCargo">
                                        <option value="{{ $m->mgGrpMieCargo ?? ' '}}">{{ $m->mgGrpMieCargo }}
                                        </option>
                                        @foreach ($cargos as $f)
                                            <option value="{{ $f['maCarNom'] }}">{{ $f['maCarNom'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Direccion</label>
                                    <input id="lmgGrpMieDir" name="lmgGrpMieDir" type="text" class="form-control"
                                        value="{{ $m->mgGrpMieDir ?? ' '}}">
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Telefono</label>
                                    <input id="lmgGrpMieTelf" name="lmgGrpMieTelf" type="text" class="form-control"
                                        value="{{ $m->mgGrpMieTelf ?? ' '}}">
                                </div>

                                <div class="mb-3">
                                    <label for="" class="form-label">Estado Civil</label>
                                    <select name="lmgGrpMieEciv" id="lmgGrpMieEciv" class="form-control">
                                        <option value="{{ $m->mgGrpMieEciv ?? ' '}}">{{ $m->mgGrpMieEciv ?? ' '}}
                                        </option>
                                        <option value="SOLTERO">SOLTERO</option>
                                        <option value="SOLTERA">SOLTERA</option>
                                        <option value="CASADO">CASADO</option>
                                        <option value="CASADA">CASADA</option>
                                        <option value="VIUDO">VIUDO</option>
                                        <option value="VIUDA">VIUDA</option>
                                        <option value="SEPARADO">SEPARADO</option>
                                        <option value="DIVORCIADO">DIVORCIADO</option>
                                        <option value="CONCUBINATO">CONCUBINATO</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="" class="form-label">Fecha de Nacimiento</label>
                                    <input id="lmgGrpMieFnac" name="lmgGrpMieFnac" type="date" class="form-control"
                                        value="{{ $m->mgGrpMieFnac ?? ' '}}">
                                </div>

                                <div class="mb-3">
                                    <label for="" class="form-label">Fecha de Conversion</label>
                                    <input id="lmgGrpMieFconv" name="lmgGrpMieFconv" type="date" class="form-control"
                                        value="{{ $m->mgGrpMieFconv ?? ' '}}">
                                </div>

                                <div class="mb-3">
                                    <label for="" class="form-label">Clasificacion</label>
                                    <select name="lmgGrpMieClas" id="lmgGrpMieClas" class="form-control">
                                        <option value="{{ $m->mgGrpMieClas ?? ' '}}">{{ $m->mgGrpMieClas ?? ' '}}
                                        </option>
                                        @foreach ($clasificacion as $clas)
                                            <option value="{{ $clas['maTMieNomTM']}}">{{ $clas['maTMieNomTM']}}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="" class="form-label">Notas:</label>
                                    <textarea id="lmgGrpMieNotas" name="lmgGrpMieNotas" class="form-control" aria-label="Notas"
                                        value="{{ $m->mgGrpMieNotas ?? ' '}}">{{ $m->mgGrpMieNotas ?? ' '}}</textarea>
                                </div>

                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox"
                                            value="{{ $m->mgGrpMieBauAgua ?? ' '}}" <?php echo $m->mgGrpMieBauAgua == 1 ? ' checked' : ''; ?> id="mgGrpMieBauAgua"
                                            name="mgGrpMieBauAgua">
                                        <label class="form-check-label" for="mgGrpMieBauAgua">
                                            Bautizo en agua
                                        </label>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="{{ $m->mgGrpMieBauES ?? ' '}}"
                                            <?php echo $m->mgGrpMieBauES == 1 ? ' checked' : ''; ?> id="mgGrpMieBauES" name="mgGrpMieBauES">
                                        <label class="form-check-label" for="mgGrpMieBauES">
                                            Bautizo en Espiritu
                                        </label>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="{{ $m->mgGrpMieBaja ?? ' '}}"
                                            <?php echo $m->mgGrpMieBaja == 1 ? ' checked' : ''; ?> id="mgGrpMieBaja" name="mgGrpMieBaja">
                                        <label class="form-check-label" for="mgGrpMieBaja">
                                            Baja
                                        </label>
                                    </div>
                                </div>

                                <a href="/mggrpmie/{{ $mggrp->mgGrpId }}/edit" class="btn btn-secondary">Cancelar</a>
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
            $('.mgGrpMieCmie').select2()
            $('.mgGrpMieCgrp').select2()

            $('#mgGrpMieCmie').on('change', function(e) {
                var id = e.target.value;
                console.log('codigo seleccion depto ', id);
                $.get('{{ url('get_Miembro') }}/' + id, function(data) {
                    // console.log('codigo seleccion depto ', id);
                    console.log('datos del miembro: ', data);

                    // $('#mdLidCcar').empty();
                    $.each(data, function(index, value) {
                        //     $("#mdLidCcar").append('<option value="' + value.maCarCcar + '">' +
                        //         value.maCarNom + '</option>');
                        $('#mgGrpMieNmie').val(value.mdMieNmie);
                        $('#mgGrpMieDir').val(value.mdMieDir);
                        $('#mgGrpMieTelf').val(value.mdMieTelf);
                        $('#mgGrpMieEciv').val(value.mdMieEciv);
                        $('#mgGrpMieFnac').val(value.mdMieFnac);
                        $('#mgGrpMieFconv').val(value.mdMieFConv);
                        $('#mgGrpMieNotas').val(value.mdMieObs);
                        if (value.mdMieLBau != '') {
                            $("#mgGrpMieBauAgua").prop("checked", true);
                        } else {
                            $("#mgGrpMieBauAgua").prop("checked", false);
                        }
                        if (value.mdMieBauES == 1) {
                            $('#mgGrpMieBauES').prop("checked", true);
                        } else {
                            $('#mgGrpMieBauES').prop("checked", false);
                        }

                        if (value.mdMieBaja == 1) {
                            $('#mgGrpMieBaja').prop("checked", true);
                        } else {
                            $('#mgGrpMieBaja').prop("checked", false);
                        }
                    });
                });

            });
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
                url: "{{ route('mggrpmie.edit_mie') }}",
                data: "id=" + id + "&_token={{ csrf_token() }}",
                dataType: "json",
                method: "POST",
                success: function(result) {
                    console.log("resultado consulta: ", result);
                    $('#lid').val(result.id);
                    $('#lmgGrpMieCgrp').val(result.mgGrpMieCgrp);
                    $('#lmgGrpMieCmie').val(result.mgGrpMieCmie);
                    $('#lmgGrpMieNmie').val(result.mgGrpMieNmie);
                    $('#lmgGrpMieCargo').val(result.mgGrpMieCargo);
                    $('#lmgGrpMieDir').val(result.mgGrpMieDir);
                    $('#lmgGrpMieTelf').val(result.mgGrpMieTelf);
                    $('#lmgGrpMieEciv').val(result.mgGrpMieEciv);
                    $('#lmgGrpMieFnac').val(result.mgGrpMieFnac);
                    $('#lmgGrpMieFconv').val(result.mgGrpMieFconv);
                    $('#lmgGrpMieClas').val(result.mgGrpMieClas);
                    $('#lmgGrpMieNotas').val(result.mgGrpMieNotas);
                    $('#lmgGrpMieBauAgua').val(result.mgGrpMieBauAgua);
                    $('#lmgGrpMieBauES').val(result.mgGrpMieBauES);
                    $('#lmgGrpMieBaja').val(result.mgGrpMieBaja);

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
