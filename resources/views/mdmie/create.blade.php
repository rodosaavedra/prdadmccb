@extends('adminlte::page')

@section('title', 'ADMIN')

@section('content_header')
    <h1>Crear nueva membresia</h1>
@stop

@section('content')

    <form role="form" action="{{ route('mdmie.store') }}" method="POST" class="frmmdmiecreate" enctype="multipart/form-data"
        ID="frmmdmiecreate">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        @csrf
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12  dt-responsive ">
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title">Informacion Membresia</h3>
                    </div>
                    <div class="card-body text-primary">

                        <div class="row">
                            <div class="col-lg-7">
                                <div class="mb-3">
                                    <label for="" class="form-label">Código</label>
                                    <input id="mdMieCmie" name="mdMieCmie" type="text" class="form-control"
                                        value="{{ $codmie + 1 }}" tabindex="1" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Nombre</label>
                                    <input id="mdMieNmie" name="mdMieNmie" type="text" class="form-control"
                                        tabindex="2">
                                </div>
                                @error('mdMieNmie')
                                    <p class="error-message">{{ $message }}</p>
                                @enderror

                                <div class="mb-3">
                                    <label for="" class="form-label">Observaciones:</label>
                                    <textarea id="mdMieObs" name="mdMieObs" class="form-control" aria-label="Notas" tabindex="16">
                                        </textarea>
                                </div>


                            </div>
                            <div class="col-lg-5">
                                <div class="mb-3">
                                    <!-- ENTRADA PARA SUBIR FOTO -->
                                    <div class="form-group">

                                        <div class="panel">SUBIR IMAGEN</div>

                                        <input type="file" class="nuevaImagen" name="nuevaImagen">

                                        <p class="help-block">Peso máximo de la imagen 2MB</p>

                                        <img src="../../vistas/img/productos/default/anonymous.png"
                                            class="img-thumbnail previsualizar" width="100px">

                                        <input type="hidden" name="imagenActual" id="imagenActual">

                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="row">

                            <div class="col-sm-10">
                                <div class="form-group">
                                    <label>Familias</label>
                                    <div class="input-group">
                                        <select name="mdMieCfam" id="mdMieCfam" class="form-control mdMieCfam">
                                            <option>--Escoja la familia --</option>
                                            @foreach ($familia as $f)
                                                <option value="{{ $f['mdFamCfam'] }}">{{ $f['mdFamDfam'] }}</option>
                                            @endforeach

                                        </select>
                                        <a class="btn btn-success text-light" data-toggle="modal" id="mediumButton"
                                            data-target="#modalAgregarFamilia" data-attr="{{ route('mdfam.create') }}"
                                            title="Crear familia"><i class="fa fa-plus-circle"></i>
                                        </a>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary pull-right">Guardar Informacion</button>
                    </div>

                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                <div class="card card-success">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="btn nav-link text-success" id="home-tab" data-toggle="tab" href="#home"
                                role="tab" aria-controls="home" aria-selected="true">Referen.</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn nav-link text-success" id="profile-tab" data-toggle="tab" href="#profile"
                                role="tab" aria-controls="profile" aria-selected="false">Datos Person.</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn nav-link text-success" id="messages-tab" data-toggle="tab" href="#messages"
                                role="tab" aria-controls="messages" aria-selected="false">D. Filigresia</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn nav-link text-success" id="origen-tab" data-toggle="tab" href="#origen"
                                role="tab" aria-controls="messages" aria-selected="false">Proceden.</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn nav-link active text-success" id="settings-tab" data-toggle="tab"
                                href="#settings" role="tab" aria-controls="settings"
                                aria-selected="false">Parientes</a>
                        </li>
                    </ul>
                    <div class="card-body text-success">
                        <div class="tab-content">
                            <div class="tab-pane" id="home" role="tabpanel" aria-labelledby="home-tab">
                                <!-- ENTRADA LISTAS DE PRECIOS AUXILIARES -->
                                <br>

                                <div class="row">
                                    <div class="col-sm-7">
                                        <div class="form-group">
                                            <label>Dirección</label>
                                            <input id="mdMieDir" name="mdMieDir" type="text"
                                                class="form-control mdMieDir">
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label>Cuenta con vivienda</label>
                                            <select id="mdMieTipocasa" name="mdMieTipocasa"
                                                class="form-control mdMieTipocasa">
                                                <option value="propia">Propia</option>
                                                <option value="anticretico">Anticretico</option>
                                                <option value="alquiler">Alquiler</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Telefono</label>
                                    <input id="mdMieTelf" name="mdMieTelf" type="text" class="form-control"
                                        tabindex="4">
                                </div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="mdMieCI" class="me-2 control-label">Carnet de
                                                Identidad</label>
                                            <input type="text" class="form-control" id="mdMieCI" name="mdMieCI"
                                                tabindex="3">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="mdMieExt" class="me-2 control-label">Extension</label>
                                            <select class="form-control" id="mdMieExt" name="mdMieExt" tabindex="4">
                                                <option value="LP">La Paz</option>
                                                <option value="CB">Cochabamba</option>
                                                <option value="SC">Santa Cruz</option>
                                            </select>
                                        </div>
                                    </div>

                                </div>
                                <br>
                                <div class="mb-3">
                                    <label for="" class="form-label">Sexo</label>
                                    <select name="mdMieSexo" id="mdMieSexo" class="form-control" tabindex="7">
                                        <option>
                                            --Seleccione--
                                        </option>
                                        <option value="MASCULINO">MASCULINO</option>
                                        <option value="FEMENINO">FEMENINO</option>

                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Email</label>
                                    <input id="mdMieEmail" name="mdMieEmail" type="text" class="form-control"
                                        tabindex="17">
                                </div>

                            </div>
                            <div class="tab-pane" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                                <br>
                                <div class="row">

                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="" class="form-label">Estado Civil</label>
                                            <select name="mdMieEciv" id="mdMieEciv" class="form-control" tabindex="5">
                                                <option>
                                                    ---Seleccione--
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
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="" class="form-label">Nombre de Conyugue:</label>
                                            <input id="mdMieConyu" name="mdMieConyu" type="text" class="form-control"
                                                tabindex="9">
                                        </div>
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="" class="form-label">Fecha de Nacimiento</label>
                                            <input id="mdMieFnac" name="mdMieFnac" type="date" class="form-control"
                                                tabindex="8">
                                        </div>
                                    </div>

                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="" class="form-label">Edad</label>
                                            <input id="mdMieEdad" name="mdMieEdad" type="text" class="form-control"
                                                tabindex="18" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Lugar de
                                        Nacimiento</label>
                                    <input id="mdMieLnac" name="mdMieLnac" type="text" class="form-control"
                                        tabindex="9">
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Tipo de parientezco</label>
                                    <input id="mdMieParen" name="mdMieParen" type="text" class="form-control"
                                        tabindex="18">
                                </div>
                                <div class="row">

                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="" class="form-label">Nivel Educativo</label>
                                            <select name="mdMieNivel" id="mdMieNivel" class="form-control"
                                                tabindex="5">
                                                <option>
                                                    ---Seleccione--
                                                </option>
                                                <option value="NINGUNO">NINGUNO</option>
                                                <option value="PRIMERIA">PRIMARIA</option>
                                                <option value="SECUNDARIA">SECUNDARIA</option>
                                                <option value="TECNICO">TECNICO SUPERIOR</option>
                                                <option value="LICENCITURA">LICENCIATURA</option>
                                                <option value="MAESTRIA">MAESTRIA</option>
                                                <option value="DOCTORADO">DOCTORADO</option>

                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="" class="form-label">Profession</label>
                                            <select name="mdMieProf" id="mdMieProf" class="form-control" tabindex="18">
                                                <option>--Escoja la clasificacion --</option>
                                                @foreach ($profes as $c)
                                                    <option value="{{ $c['nombre'] }}">{{ $c['nombre'] }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Ocupacion/Actividad</label>
                                    <input id="mdMieOcup" name="mdMieOcup" type="text" class="form-control"
                                        tabindex="18">
                                </div>

                            </div>
                            <div class="tab-pane" id="messages" role="tabpanel" aria-labelledby="messages-tab">
                                <br>
                                <div class="row">

                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="" class="form-label">Fecha de Conversion</label>
                                            <input id="mdMieFConv" name="mdMieFConv" type="text" class="form-control"
                                                tabindex="10">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="" class="form-label">Lugar de Conversion</label>
                                            <input id="mdMieLConv" name="mdMieLConv" type="text" class="form-control"
                                                tabindex="11">

                                        </div>
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label>Es Bautizado</label>
                                            <select name="mdMieBauAgua" class="form-control mdMieBauAgua">
                                                <option value="0" selected>No</option>
                                                <option value="1">Si</option>
                                            </select>
                                        </div>
                                        @error('mdMieBauAgua')
                                            <br>
                                            <small style="color:#FF0000">*{{ $message }}</small>
                                            <br>
                                        @enderror
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="" class="form-label">Fecha de
                                                Bautizo</label>
                                            <input id="mdMieFBau" name="mdMieFBau" type="text" class="form-control"
                                                tabindex="12">
                                        </div>
                                    </div>
                                    <div class="col-sm-5">
                                        <div class="form-group">
                                            <label for="" class="form-label">Lugar de
                                                Bautizo</label>
                                            <input id="mdMieLBau" name="mdMieLBau" type="text" class="form-control"
                                                tabindex="13">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label>Habla en lenguas</label>
                                            <select name="mdMieHabLen" class="form-control mdMieHabLen">
                                                <option value="0" selected>No</option>
                                                <option value="1">Si</option>
                                            </select>
                                        </div>
                                        @error('mdMieHabLen')
                                            <br>
                                            <small style="color:#FF0000">*{{ $message }}</small>
                                            <br>
                                        @enderror
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label>Es Bautizado en E.S.</label>
                                            <select name="mdMieBauES" class="form-control mdMieBauES">
                                                <option value="0" selected>No</option>
                                                <option value="1">Si</option>
                                            </select>
                                        </div>
                                        @error('mdMieBauES')
                                            <br>
                                            <small style="color:#FF0000">*{{ $message }}</small>
                                            <br>
                                        @enderror
                                    </div>
                                    <div class="col-sm-4">
                                        <label for="" class="form-label">Fecha de Afiliacion</label>
                                        <input id="mdMieFini" name="mdMieFini" type="date" class="form-control"
                                            tabindex="8">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Clasificacion</label>
                                    <select name="mdMieClas" id="mdMieClas" class="form-control" tabindex="14">
                                        <option>--Escoja la clasificacion --</option>
                                        @foreach ($clasificacion as $clas)
                                            <option value="{{ $clas['maCatClas'] }}">{{ $clas['maCatNcat'] }}</option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>
                            <div class="tab-pane" id="origen" role="tabpanel" aria-labelledby="origen-tab">
                                <br>

                                <div class="mb-3">
                                    <label for="" class="form-label">Donde se congregaba antes</label>
                                    <input id="mdMieProce" name="mdMieProce" type="text"
                                        class="form-control mdMieProce" tabindex="11">
                                </div>
                                <div class="mb-3">
                                    <div class="checkbox">
                                        <label class="checkbox-label" for="mdMieCarta">
                                            Tiene carta de transferencia.
                                        </label>
                                        <input class="checkbox-input mdMieCarta" type="checkbox" id="mdMieCarta"
                                            name="mdMieCarta" tabindex="19">
                                    </div>
                                </div>
                                <br>
                                <div class="mb-3">
                                    <label for="" class="form-label">Motivo de retiro de la Iglesia
                                        anterior</label>
                                    <input id="mdMieRetiant" name="mdMieRetiant" type="text" class="form-control"
                                        tabindex="11">
                                </div>
                                <div class="mb-3">

                                    <label for="" class="form-label">Fue invitado o recomendado por</label>
                                    <input id="mdMieRecom" name="mdMieRecom" type="text" class="form-control"
                                        tabindex="11">

                                </div>

                            </div>

                            <div class="tab-pane active" id="settings" role="tabpanel" aria-labelledby="settings-tab">
                                <div class="mb-3">
                                    <table id="dtfam1" class="table table-striped table-bordered shadow-lg mt-4 dtfam1"
                                        style="width:100%">
                                        <thead class="bg-primary text-white">
                                            <tr>
                                                <th scope="col">Foto</th>
                                                <th scope="col">Nombre</th>
                                                <th scope="col">E. civil</th>
                                                <th scope="col">Pariente</th>
                                                <!-- <th scope="col">Acciones</th> -->
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                    </table>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Otros familiares no congregantes:</label>
                                    <textarea class="form-control" aria-label="With textarea" id="mdMieOtros" name="mdMieOtros" aria-label="Otros"
                                        tabindex="18"> </textarea>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php

            ?>
        </div>
    </form>

    <div class="row">
        <div class="col-lg-12">
            <div class="card border-default mb-3" style="max-width: 72rem;">

                <ul class="nav nav-tabs" id="myTab1" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="home-tab1" data-toggle="tab" href="#home1" role="tab"
                            aria-controls="home" aria-selected="true">Cargos en ministerios</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="profile-tab1" data-toggle="tab" href="#profile1" role="tab"
                            aria-controls="profile" aria-selected="false">Membresia en departamento</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="messages-tab1" data-toggle="tab" href="#messages1" role="tab"
                            aria-controls="messages" aria-selected="false">Membresia en grupo</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="settings-tab1" data-toggle="tab" href="#settings1" role="tab"
                            aria-controls="settings" aria-selected="false">Historial de liderazgo</a>
                    </li>
                </ul>
                <div class="card-body text-primary">
                    <div class="tab-content">
                        <div class="tab-pane active" id="home1" role="tabpanel" aria-labelledby="home-tab">

                            {{-- <div class="card-header text-primary">Detalle de cargos</div> --}}
                            <div class="card-body text-primary">
                                <a class="btn btn-success text-light" data-toggle="modal" id="nuevo"
                                    data-target="#nuevoModalLid" data-id="{{ $codmie + 1 }}" title="Nuevo cargo"><i
                                        class="fas fa-plus-circle"></i></a>
                                <?php $cont = 0; ?>
                                <div class="table-responsive">
                                    <table id="madepc" class="table table-striped table-bordered shadow-lg mt-4"
                                        style="width:100%">
                                        <thead class="bg-primary text-white">
                                            <tr>
                                                <th scope="col">Departamento</th>
                                                <th scope="col">Cargo</th>
                                                <th scope="col">Grupo/Cursos</th>
                                                <th scope="col">Activo</th>
                                                <th scope="col">Baja</th>
                                                <th scope="col">Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @isset($datalids)
                                                @foreach ($datalids as $m)
                                                    <tr>
                                                        <td> {{ $m->depto }}</td>
                                                        <td> {{ $m->cargo }}</td>
                                                        <td> {{ $m->mdLidCurGrp }}</td>
                                                        <?php
                                                        if ($m->mdLidActi != 0) {
                                                            // echo'<td><div class="form-check form-switch"><input class="form-check-input btnActivar" type="checkbox" id="btnActivar" idLider="' . $m->mdLidClid . '" estadoActivo="0"></div></td>';
                                                            // echo '<td><button class="btn btn-success btn-sm btnActivar" idLider="' . $m->mdLidClid . '" estadoActivo="1">Activo</button></td>';
                                                            echo '<td><button class="btn btn-success btn-sm btnActivar" idLider="' . $m->mdLidClid . '" estadoActivo="0">Activo</button></td>';
                                                        } else {
                                                            echo '<td><button class="btn btn-danger btn-sm btnActivar" idLider="' . $m->mdLidClid . '" estadoActivo="1">Desactivo</button></td>';
                                                            // echo'<td><div class="form-check form-switch"><input class="form-check-input btnActivar" type="checkbox" id="btnActivar" checked idLider="' . $m->mdLidClid . '" estadoActivo="1"></div></td>';
                                                        }
                                                        ?>
                                                        <?php
                                                        if ($m->mdLidBaja != 0) {
                                                            echo '<td><button class="btn btn-danger btn-sm btnBaja" idLider="' . $m->mdLidClid . '" estadoBaja="0">Baja</button></td>';
                                                        } else {
                                                            echo '<td><button class="btn btn-success btn-sm btnBaja" idLider="' . $m->mdLidClid . '" estadoBaja="1">Alta</button></td>';
                                                        }
                                                        ?>
                                                        <td>
                                                            <form action="{{ route('mdmie.destroylid', $m->mdLidClid) }}"
                                                                method="POST" class="form-deleted-mdlid"
                                                                id="form-deleted-mdlid" name="form-deleted">
                                                                {{-- <a class="btn btn-success text-light" data-toggle="modal"
                                                            id="editar" data-target="#editarModal"
                                                            data-id="{{ $m->mdLidClid }}" title="Modificar"><i
                                                                class="fa fa-edit"></i></a> --}}
                                                                <a href="mdlid/{{ $m->maDepCdep }}/edit"
                                                                    class="btn btn-success text-light"><i
                                                                        class='fa fa-edit'></i></a>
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
                        <div class="tab-pane" id="profile1" role="tabpanel" aria-labelledby="profile-tab">

                            {{-- <div class="card-header text-primary">Pertenece a departamentos</div> --}}
                            <div class="card-body text-primary">

                                <a class="btn btn-success text-light" data-toggle="modal" id="nuevo"
                                    data-target="#nuevoModal" data-id="{{ $codmie + 1 }}"
                                    title="Nuevo departamento"><i class="fas fa-plus-circle"></i></a>
                                <?php $cont = 0; ?>
                                <div class="table-responsive">
                                    <table id="madepc2" class="table table-striped table-bordered shadow-lg mt-4"
                                        style="width:100%">
                                        <thead class="bg-primary text-white">
                                            <tr>
                                                <th scope="col">Departamento</th>
                                                <th scope="col">Estado</th>
                                                <th scope="col">Baja</th>
                                                <th scope="col">Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @isset($mdmiedep)
                                                @foreach ($mdmiedep as $m)
                                                    <tr>
                                                        <td> {{ $m->depto }}</td>
                                                        <td> {{ $m->mdMieDepTmie }}</td>
                                                        <?php
                                                        if ($m->mdMieDepBaja != 0) {
                                                            echo '<td><button class="btn btn-danger btn-sm btnBajadep" idLider="' . $m->id . '" estadoBaja="0">Baja</button></td>';
                                                        } else {
                                                            echo '<td><button class="btn btn-success btn-sm btnBajadep" idLider="' . $m->id . '" estadoBaja="1">Alta</button></td>';
                                                        }
                                                        ?>
                                                        <td>
                                                            <form action="{{ route('mdmie.destroydep', $m->id) }}"
                                                                method="POST" class="form-deleted" id="form-deleted"
                                                                name="form-deleted">
                                                                {{-- <a class="btn btn-success text-light" data-toggle="modal"
                                                            id="editar" data-target="#editarModal"
                                                            data-id="{{ $m->id }}" title="Modificar"><i
                                                                class="fa fa-edit"></i></a> --}}
                                                                <a href="mdmiedep/{{ $m->mdMieDepCdep }}/edit"
                                                                    class="btn btn-success text-light"><i
                                                                        class='fa fa-edit'></i></a>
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
                        <div class="tab-pane" id="messages1" role="tabpanel" aria-labelledby="messages-tab">

                            {{-- <div class="card-header text-primary">Pertenencia en grupo familiar</div> --}}
                            <div class="card-body text-primary">
                                <a class="btn btn-success text-light" data-toggle="modal" id="nuevogrp"
                                    data-target="#nuevoModalgrp" data-id="{{ $codmie + 1 }}" title="Agregar grupo"><i
                                        class="fas fa-plus-circle"></i></a>
                                <?php $cont = 0; ?>
                                <div class="table-responsive">
                                    <table id="madepc3" class="table table-striped table-bordered shadow-lg mt-4"
                                        style="width:100%">
                                        <thead class="bg-primary text-white">
                                            <tr>
                                                <th scope="col">Grupo familiar</th>
                                                <th scope="col">Cargo</th>
                                                <th scope="col">Clasificación</th>
                                                <th scope="col">Baja</th>
                                                <th scope="col">Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @isset($mggrpmies)
                                                @foreach ($mggrpmies as $m)
                                                    <tr>
                                                        <td> {{ $m->mgGrpNomb }}</td>
                                                        <td> {{ $m->mgGrpMieCargo }}</td>
                                                        <td> {{ $m->mgGrpMieClas }}</td>
                                                        <?php
                                                        if ($m->mgGrpMieBaja != 0) {
                                                            echo '<td><button class="btn btn-danger btn-sm btnBajagrp" idLider="' . $m->id . '" estadoBaja="0">Baja</button></td>';
                                                        } else {
                                                            echo '<td><button class="btn btn-success btn-sm btnBajagrp" idLider="' . $m->id . '" estadoBaja="1">Alta</button></td>';
                                                        }
                                                        ?>
                                                        <td>
                                                            <form action="{{ route('mdmie.destroygrp', $m->id) }}"
                                                                method="POST" class="form-deletedgrp" id="form-deletedgrp"
                                                                name="form-deletedgrp">
                                                                <a href="mggrpmie/{{ $m->mgGrpId }}/edit"
                                                                    class="btn btn-success text-light"><i
                                                                        class='fa fa-edit'></i></a>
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
                        <div class="tab-pane" id="settings1" role="tabpanel" aria-labelledby="settings-tab">
                            <br>
                            <div class="card-header text-primary">Historial</div>
                            <div class="card-body text-primary">

                            </div>
                        </div>
                    </div>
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
                    <h3>Asignar cargo de liderazgo</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="mediumBody">
                    <div>
                        <!---the result to be displayed apply here- /mdmie/storecar-->
                        <div class="box box-success">
                            <form action="{{ route('mdmie.storecar') }}" method="POST">
                                @csrf
                                <input class="form-check-input mdLidCmie" type="hidden" value="{{ $codmie + 1 }}"
                                    id="mdLidCmie" name="mdLidCmie">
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
                                    <label for="" class="form-label">Gestion</label>
                                    {{-- <input id="mdLidGst" name="mdLidGst" type="text" class="form-control" tabindex="3"> --}}
                                    <select class="mdLidGst form-control" name="mdLidGst" id="mdLidGst">
                                        {{-- <option>--Escoja gestion activa --</option> --}}
                                        @foreach ($gestion as $g)
                                            <option value="{{ $g['id'] }}">{{ $g['id'] }}</option>
                                        @endforeach
                                    </select>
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
                                <p class="md:space-x-1 space-y-1 md:space-y-0 mb-4">
                                    <button class="btn btn-default" type="button" data-bs-toggle="collapse"
                                        data-bs-target=".multi-collapse" aria-expanded="false"
                                        aria-controls="multiCollapseExample4"><i class="fas fa-plus-circle"></i>
                                        Datos de membresia</button>
                                </p>
                                <div class="row">
                                    <div class="col">
                                        <div class="collapse multi-collapse" id="multiCollapseExample4">
                                            <div class="card card-body">
                                                <div class="mb-3">
                                                    <label for="" class="form-label">Curso/grupo</label>
                                                    <input id="mdLidCurGrp" name="mdLidCurGrp" type="text"
                                                        class="form-control" tabindex="3">
                                                </div>

                                                <div class="mb-3">
                                                    <label for="" class="form-label">Observaciones:</label>

                                                    <textarea id="mdLidNotas" name="mdLidNotas" class="form-control" aria-label="Notas"></textarea>
                                                </div>
                                                <div class="mb-3">

                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="mdLidBaja" name="mdLidBaja">
                                                        <label class="form-check-label" for="mdLidBaja">
                                                            Baja
                                                        </label>
                                                    </div>

                                                </div>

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
    <!--medium modal departamento-->
    <div class="modal fade" id="nuevoModal" tabindex="-1" role="dialog" aria-labelledby="mediumModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>Asignar departamento</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="mediumBody">
                    <div>
                        <!---the result to be displayed apply here--->
                        <div class="box box-success">
                            <form action="{{ route('mdmie.storedep') }}" method="POST">
                                @csrf
                                <input class="form-check-input mdMieDepCmie" type="hidden" value="{{ $codmie + 1 }}"
                                    id="mdMieDepCmie" name="mdMieDepCmie">
                                <div class="mb-3">
                                    <label for="" class="form-label">Código de ministerio</label>
                                    <select name="mdMieDepCdep" id="mdMieDepCdep" class="mdMieDepCdep form-control"
                                        tabindex="2">
                                        <option>--Escoja un nombre de ministerio --</option>
                                        @foreach ($deptos as $c)
                                            <option value="{{ $c['maDepCdep'] }}">{{ $c['maDepNdep'] }}
                                            </option>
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
                                <p class="md:space-x-1 space-y-1 md:space-y-0 mb-4">
                                    <button class="btn btn-default" type="button" data-bs-toggle="collapse"
                                        data-bs-target=".multi-collapse" aria-expanded="false"
                                        aria-controls="multiCollapseExample1"><i class="fas fa-plus-circle"></i>
                                        Datos de
                                        Membresia</button>
                                </p>
                                <div class="row">
                                    <div class="col">
                                        <div class="collapse multi-collapse" id="multiCollapseExample1">
                                            <div class="card card-body">
                                                <div class="mb-3">
                                                    <label for="" class="form-label">Notas:</label>
                                                    <textarea id="mdMieDepNotas" name="mdMieDepNotas" class="form-control" aria-label="Notas" tabindex="4"></textarea>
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
        </div>
    </div>
    <!--medium modal grupo-->
    <div class="modal fade" id="nuevoModalgrp" tabindex="-1" role="dialog" aria-labelledby="mediumModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>Agregar grupo familiar</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="mediumBody">
                    <div>
                        <!---the result to be displayed apply here--->
                        <div class="box box-success">
                            <form action="{{ route('mdmie.storegrp') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="" class="form-label">Código de filigresia</label>
                                    <input name="mgGrpMieCmie" id="mgGrpMieCmie" type="hidden"
                                        value="{{ $codmie + 1 }}" tabindex="1">
                                    <select id="mgGrpMieCgrp" name="mgGrpMieCgrp" class="mgGrpMieCmie form-control"
                                        tabindex="2">
                                        <option>--Escoja un grupo familiar --</option>
                                        @foreach ($grupos as $c)
                                            <option value="{{ $c['mgGrpId'] }}">{{ $c['mgGrpNomb'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Tipo de membresia</label>
                                    <select class="mgGrpMieCargo form-control" name="mgGrpMieCargo" id="mgGrpMieCargo">
                                        <option>-- Seleccione tipo de membresia --</option>
                                        @foreach ($cargosgrp as $f)
                                            <option value="{{ $f['maCarNom'] }}">{{ $f['maCarNom'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Clasificacion</label>
                                    <select name="mgGrpMieClas" id="mgGrpMieClas" class="form-control">
                                        <option>-- Seleccione estado de membresia --</option>
                                        @foreach ($clasifica as $clas)
                                            <option value="{{ $clas['maTMieNomTM'] }}">
                                                {{ $clas['maTMieNomTM'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <p class="md:space-x-1 space-y-1 md:space-y-0 mb-4">
                                    <button class="btn btn-default" type="button" data-bs-toggle="collapse"
                                        data-bs-target=".multi-collapse" aria-expanded="false"
                                        aria-controls="multiCollapseExample1"><i class="fas fa-plus-circle"></i>
                                        Datos de membresia</button>
                                </p>
                                <div class="row">
                                    <div class="col">
                                        <div class="collapse multi-collapse" id="multiCollapseExample1">
                                            <div class="card card-body">
                                                <div class="mb-3">
                                                    <label for="" class="form-label">Nombre</label>
                                                    <input id="mgGrpMieNmie" name="mgGrpMieNmie" type="text"
                                                        class="form-control">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="" class="form-label">Direccion</label>
                                                    <input id="mgGrpMieDir" name="mgGrpMieDir" type="text"
                                                        class="form-control">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="" class="form-label">Telefono</label>
                                                    <input id="mgGrpMieTelf" name="mgGrpMieTelf" type="text"
                                                        class="form-control">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="" class="form-label">Estado Civil</label>
                                                    <select name="mgGrpMieEciv" id="mgGrpMieEciv" class="form-control">
                                                        <option> ----seleccionar---</option>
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
                                                    <label for="" class="form-label">Fecha de
                                                        Nacimiento</label>
                                                    <input id="mgGrpMieFnac" name="mgGrpMieFnac" type="date"
                                                        class="form-control">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="" class="form-label">Fecha de
                                                        Conversion</label>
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
                                                        <input class="form-check-input" type="checkbox"
                                                            id="mgGrpMieBauES" name="mgGrpMieBauES">
                                                        <label class="form-check-label" for="mgGrpMieBauES">
                                                            Bautizo en Espiritu
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="mb-3">

                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" id="mgGrpMieBaja"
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
        </div>

    </div>
    <!---------->
    <div class="modal fade" id="professionModal" tabindex="-1" role="dialog" aria-labelledby="professionModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="professionModalLabel">Agregar Profesión</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="frmprofes" action="{{ route('profes.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="name">Nombre de la Profesión</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>


@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
    {{-- <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" /> --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">

    <style>
        .p {
            color: red;
        }

        .select2-container {
            width: 100% !important;
            font-size: 13px;
        }

        label {
            font-size: 13px;
        }

        .text-success {
            font-size: 13px;
        }

        input[type="text"] {
            height: 30px;
        }

        select {
            height: 30px;
            font-size: 13px;
        }

        input[type="file"] {
            font-size: 13px;
        }

        /* p {
                        font-size: 13px;
                    } */
        .card-title {
            font-size: 14px;
        }

        .card-header {
            height: 30px;
        }

        .form-control {
            font-size: 13px;
        }
    </style>
@stop

@section('js')

    {{-- <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script> --}}
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap5.min.js"></script>
    {{-- <script src="../public/js/mdmie.js"></script> --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous">
    </script>

    <script type="text/javascript">
        $(document).ready(function() {
            $('.mdMieCfam').select2()
            $('#mdMieHabLen').change(function() {
                if ($('#mdMieHabLen').is(':checked')) {
                    $('#mdMieHabLen').val("1");
                } else {

                    $('#mdMieHabLen').val("0");
                }
            });
            $('#mdMieBauES').change(function() {
                if ($('#mdMieBauES').is(':checked')) {
                    $('#mdMieBauES').val("1");
                } else {

                    $('#mdMieBauES').val("0");
                }
            });
            $('#mdMieBaja').change(function() {
                if ($('#mdMieBaja').is(':checked')) {
                    $('#mdMieBaja').val("1");
                } else {

                    $('#mdMieBaja').val("0");
                }
            });
            /*
                        $('.mdMieCfam').select2({

                            placeholder: 'Seleccionar familia',

                            ajax: {

                                url: '/ajax_familia',

                                dataType: 'json',

                                delay: 250,

                                processResults: function(data) {

                                    return {

                                        results: $.map(data, function(item) {

                                            return {

                                                text: item.mdFamDfam,

                                                id: item.mdFamCfam

                                            }

                                        })

                                    };

                                },

                                cache: true

                            }

                        }); */

        })
        /*=============================================
        SUBIENDO LA FOTO DEL mdmie
        =============================================*/

        $(".nuevaImagen").change(function() {
            var imagen = this.files[0];

            /*=============================================
             VALIDAMOS EL FORMATO DE LA IMAGEN SEA JPG O PNG
              =============================================*/

            if (imagen["type"] != "image/jpeg" && imagen["type"] != "image/png") {
                $(".nuevaImagen").val("");

                swal({
                    title: "Error al subir la imagen",
                    text: "¡La imagen debe estar en formato JPG o PNG!",
                    type: "error",
                    confirmButtonText: "¡Cerrar!",
                });
            } else if (imagen["size"] > 2000000) {
                $(".nuevaImagen").val("");

                swal({
                    title: "Error al subir la imagen",
                    text: "¡La imagen no debe pesar más de 2MB!",
                    type: "error",
                    confirmButtonText: "¡Cerrar!",
                });
            } else {
                var datosImagen = new FileReader();
                datosImagen.readAsDataURL(imagen);

                $(datosImagen).on("load", function(event) {
                    var rutaImagen = event.target.result;
                    console.log(rutaImagen);
                    $(".previsualizar").attr("src", rutaImagen);
                });
            }
        });
        $(document).ready(function() {
            $('#mdMieCfam').select2();
        });
        /******** */
        $(document).ready(function() {

            var token = $('meta[name="csrf-token"]').attr('content');
            $('#mdMieCfam').on('change', function(e) {
                e.preventDefault();
                var id = $(this).val();
                // var datos = new FormData();
                // datos.append("data", id);
                $.ajax({
                    url: '{{ route('mdmie.parientes') }}', // Cambia "obtener-datos" por la ruta de tu función en el controlador
                    method: 'POST',
                    data: {
                        data: id,
                        _token: token
                    },
                    success: function(response) {
                        console.log(response);
                        $('#dtfam1').DataTable({

                            destroy: true,
                            data: response,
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
                            },
                            columns: [{
                                    data: "imagen",
                                    render: function(data, type, row, meta) {
                                        return '<img src="../../' + data +
                                            '" width="50">';
                                    }
                                },
                                {
                                    data: "mdMieNmie"
                                },
                                {
                                    data: "mdMieEciv"
                                },
                                {
                                    data: "mdMieParen"
                                }
                                /*,
                                                                {
                                                                    data: "mdMieCmie"
                                                                }*/
                            ]
                        });
                        //$('#a').click();
                        //window.open("/pdfCumple?defecha="+nombre +"&afecha="+nombre2,"_blank");
                    }
                });
            });
        });
        $(document).ready(function() {
            $('#mdMieFnac').on('change', function() {
                var fechaNacimiento = $(this).val();
                var edad = calcularEdad(fechaNacimiento);
                $('#mdMieEdad').val(edad);
            });

            function calcularEdad(fechaNacimiento) {
                var hoy = new Date();
                var fechaNac = new Date(fechaNacimiento);
                var edad = hoy.getFullYear() - fechaNac.getFullYear();
                var mes = hoy.getMonth() - fechaNac.getMonth();

                if (mes < 0 || (mes === 0 && hoy.getDate() < fechaNac.getDate())) {
                    edad--;
                }

                return edad;
            }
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

            $('#ldeptos').on('change', function(e) {
                var id = e.target.value;
                cargos(id);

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
            /* $('#mdLidActi').change(function() {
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
            }); */
            $("#madepc").on("click", ".btnBaja", function() {
                var idLider = $(this).attr("idLider");
                var estadoBaja = $(this).attr("estadoBaja");
                console.log(idLider, estadoBaja);

                $.ajax({
                    type: "post",
                    url: "estadoMdlidbaja",
                    data: {
                        idLider: idLider,
                        estadoBaja: estadoBaja
                    },
                    success: function(respuesta) {
                        // alert("Se ha realizado el POST con exito " + respuesta);
                        //console.log(respuesta);
                        if (window.matchMedia("(max-width:767px)").matches) {
                            // swal({
                            //     title: "El estado del grupo ha sido actualizado",
                            //     type: "success",
                            //     confirmButtonText: "¡Cerrar!"
                            // }).then(function(result) {
                            //     if (result.value) {
                            //         window.location = "";
                            //     }
                            // });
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

                if (estadoBaja == 1) {

                    $(this).removeClass('btn-success');
                    $(this).addClass('btn-danger');
                    $(this).html('Baja');
                    $(this).attr('estadoBaja', 0);

                } else {

                    $(this).addClass('btn-success');
                    $(this).removeClass('btn-danger');
                    $(this).html('Alta');
                    $(this).attr('estadoBaja', 1);

                }

            })
            $("#madepc").on("click", ".btnActivar", function() {
                var idLider = $(this).attr("idLider");
                var estadoActivo = $(this).attr("estadoActivo");
                console.log(idLider, estadoActivo);
                // alert($('#btnActivar').val());
                $.ajax({
                    type: "post",
                    url: "estadoMdlidacti",
                    data: {
                        idLider: idLider,
                        estadoActivo: estadoActivo
                    },
                    success: function(respuesta) {
                        // alert("Se ha realizado el POST con exito " + respuesta);
                        //console.log(respuesta);
                        if (window.matchMedia("(max-width:767px)").matches) {
                            swal({
                                title: "El estado del grupo ha sido actualizado",
                                type: "success",
                                confirmButtonText: "¡Cerrar!"
                            }).then(function(result) {
                                if (result.value) {
                                    window.location = "";
                                }
                            });
                            // Swal.fire({
                            //     position: 'center',
                            //     icon: 'success',
                            //     title: "El estado del grupo ha sido actualizado",
                            //     type: "success",
                            //     showConfirmButton: false,
                            //     timer: 1500
                            // })
                        }
                    }
                })

                if (estadoActivo == 0) {

                    $(this).removeClass('btn-success');
                    $(this).addClass('btn-danger');
                    $(this).html('Desactivo');
                    $(this).attr('estadoActivo', 1);

                } else {

                    $(this).addClass('btn-success');
                    $(this).removeClass('btn-danger');
                    $(this).html('Activo');
                    $(this).attr('estadoActivo', 0);

                }

            })
            $("#madepc2").on("click", ".btnBajadep", function() {
                var idLider = $(this).attr("idLider");
                var estadoBaja = $(this).attr("estadoBaja");
                console.log(idLider, estadoBaja);

                $.ajax({
                    type: "post",
                    url: "estadoMadepbaja",
                    data: {
                        idLider: idLider,
                        estadoBaja: estadoBaja
                    },
                    success: function(respuesta) {
                        // alert("Se ha realizado el POST con exito " + respuesta);
                        //console.log(respuesta);
                        if (window.matchMedia("(max-width:767px)").matches) {
                            // swal({
                            //     title: "El estado del grupo ha sido actualizado",
                            //     type: "success",
                            //     confirmButtonText: "¡Cerrar!"
                            // }).then(function(result) {
                            //     if (result.value) {
                            //         window.location = "";
                            //     }
                            // });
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

                if (estadoBaja == 1) {

                    $(this).removeClass('btn-success');
                    $(this).addClass('btn-danger');
                    $(this).html('Baja');
                    $(this).attr('estadoBaja', 0);

                } else {

                    $(this).addClass('btn-success');
                    $(this).removeClass('btn-danger');
                    $(this).html('Alta');
                    $(this).attr('estadoBaja', 1);

                }
            })
            $("#madepc3").on("click", ".btnBajagrp", function() {
                var idLider = $(this).attr("idLider");
                var estadoBaja = $(this).attr("estadoBaja");
                console.log(idLider, estadoBaja);

                $.ajax({
                    type: "post",
                    url: "estadoMggrpbaja",
                    data: {
                        idLider: idLider,
                        estadoBaja: estadoBaja
                    },
                    success: function(respuesta) {
                        // alert("Se ha realizado el POST con exito " + respuesta);
                        //console.log(respuesta);
                        if (window.matchMedia("(max-width:767px)").matches) {
                            // swal({
                            //     title: "El estado del grupo ha sido actualizado",
                            //     type: "success",
                            //     confirmButtonText: "¡Cerrar!"
                            // }).then(function(result) {
                            //     if (result.value) {
                            //         window.location = "";
                            //     }
                            // });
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

                if (estadoBaja == 1) {

                    $(this).removeClass('btn-success');
                    $(this).addClass('btn-danger');
                    $(this).html('Baja');
                    $(this).attr('estadoBaja', 0);

                } else {

                    $(this).addClass('btn-success');
                    $(this).removeClass('btn-danger');
                    $(this).html('Alta');
                    $(this).attr('estadoBaja', 1);

                }

            })
        });
    </script>

@stop
