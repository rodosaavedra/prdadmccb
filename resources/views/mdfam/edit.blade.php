@extends('adminlte::page')

@section('title', 'Administrador')

@section('content_header')
    <h5>Mantenimiento de Familia</h5>
@stop

@section('content')
    <div class="row">
        <div class="col-lg-5 col-md-5 col-sm-12 col-xs-12">
            <div class="card border-primary mb-3" style="max-width: 36rem;">
                <div class="card-header">Descripcion de Familia</div>
                <div class="card-body text-primary">
                    <form action="/mdfam/{{ $mdfam->mdFamCfam }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="" class="form-label">Código</label>
                            <input id="mdFamCfam" name="mdFamCfam" type="text" class="form-control"
                                value="{{ $mdfam->mdFamCfam }}" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Nombre de la familia</label>
                            <input id="mdFamDfam" name="mdFamDfam" type="text" class="form-control"
                                value="{{ $mdfam->mdFamDfam }}">
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Direccion</label>
                            <input id="mdFamDir" name="mdFamDir" type="text" class="form-control"
                                value="{{ $mdfam->mdFamDir }}">
                        </div>
                        <p class="md:space-x-1 space-y-1 md:space-y-0 mb-4">
                            <button class="btn btn-default" type="button" data-bs-toggle="collapse"
                                data-bs-target=".multi-collapse" aria-expanded="false"
                                aria-controls="multiCollapseExample2"><i class="fas fa-plus-circle"></i> Datos
                                de Familia</button>
                        </p>
                        <div class="row">
                            <div class="col">
                                <div class="collapse multi-collapse" id="multiCollapseExample2">
                                    <div class="card card-body">
                                        <div class="mb-3">
                                            <label for="" class="form-label">Telefono</label>
                                            <input id="mdFamTelf" name="mdFamTelf" type="text" class="form-control"
                                                value="{{ $mdfam->mdFamTelf }}">
                                        </div>

                                        <div class="mb-3">
                                            <label for="" class="form-label">Nombre del padre</label>
                                            <input id="mdFamPadre" name="mdFamPadre" type="text" class="form-control"
                                                value="{{ $mdfam->mdFamPadre }}">
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Nombre de la madre</label>
                                            <input id="mdFamMadre" name="mdFamMadre" type="text" class="form-control"
                                                value="{{ $mdfam->mdFamMadre }}">
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Numero de miembros en la familia</label>
                                            <input id="mdFamNInt" name="mdFamNInt" type="text" class="form-control"
                                                value="{{ $mdfam->mdFamNInt }}">
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Observaciones:</label>

                                            <textarea id="mdFamNotas" name="mdFamNotas" class="form-control" aria-label="Notas"
                                                value="{{ $mdfam->mdFamNotas }}">{{ $mdfam->mdFamNotas }}</textarea>
                                        </div>
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                    value="{{ $mdfam->mdFamBaja }}" <?php echo $mdfam->mdFamBaja == 1 ? ' checked' : ''; ?> id="mdFamBaja"
                                                    name="mdFamBaja">
                                                <label class="form-check-label" for="mdFamBaja">
                                                    Baja
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <a href="/mdfam" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </form>
                </div>
            </div>



        </div>

        <div class="col-lg-5 col-md-5 col-sm-12 col-xs-12">
            <div class="card border-success mb-3" style="max-width: 36rem;">
                <div class="card-header">Datos de Membresia</div>
                <div class="card-body text-success">
                    {{-- <a href="{{ route('mdfam.createmie', ['mdFamCfam' => $mdfam->mdFamCfam]) }}"
                        class="btn btn-primary mb-3">CREAR NUEVO</a> --}}
                    <a class="btn btn-success text-light" data-toggle="modal" id="nuevo" data-target="#nuevoModal"
                        data-id="{{ $mdfam->mdFamCfam }}" title="Nuevo"><i class="fas fa-plus-circle"></i></a>
                    <table id="mdfamie" class="table table-striped table-bordered shadow-lg mt-4" style="width:100%">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th scope="col">Nombre y apellido</th>
                                <th scope="col">Parentesco</th>
                                <th scope="col">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @isset($datamies)
                                @foreach ($datamies as $m)
                                    <tr>
                                        <td> {{ $m->mdMieNmie }}</td>
                                        <td> {{ $m->mdMieParen }}</td>
                                        <td>
                                            <form action="{{ route('mdfam.destroymie', $m->mdMieCmie) }}" method="POST"
                                                class="form-delete" id="form-delete" name="form-delete">
                                                <a class="btn btn-success text-light" data-toggle="modal" id="editar"
                                                    data-target="#editarModal" data-id="{{ $m->mdMieCmie }}"
                                                    title="Modificar"><i class="fa fa-edit"></i></a>
                                                {{-- <a href="/mdfam/editmie/{{ $m->mdMieCmie }}" class="btn btn-info"><i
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

    <!--medium modal nuevo cargo-->
    <div class="modal fade" id="nuevoModal" tabindex="-1" role="dialog" aria-labelledby="mediumModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>NUEVO KARDEX MEMBRESIA</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="mediumBody">
                    <div>
                        <!---the result to be displayed apply here--->
                        <div class="box box-success">
                            <form action="/mdfam/storemie" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="" class="form-label">Buscar membresia existente</label>
                                    <select name="mgGrpMieCmie" id="mgGrpMieCmie" class="mgGrpMieCmie form-control"
                                        tabindex="2">
                                        <option>--Escoja un nombre de la membresia --</option>
                                        @foreach ($miembros as $c)
                                            <option value="{{ $c['mdMieCmie'] }}">{{ $c['mdMieNmie'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Código</label>
                                    <input id="mdMieCmie" name="mdMieCmie" type="text" class="form-control" tabindex="1"
                                        readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Nombre</label>
                                    <input id="mdMieNmie" name="mdMieNmie" type="text" class="form-control" tabindex="2">
                                </div>
                                <ul class="nav nav-tabs" id="myTab1" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="home-tab1" data-toggle="tab" href="#home1" role="tab"
                                            aria-controls="home" aria-selected="true">Referencias</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="profile-tab1" data-toggle="tab" href="#profile1"
                                            role="tab" aria-controls="profile" aria-selected="false">Datos Person.</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="messages-tab1" data-toggle="tab" href="#messages1"
                                            role="tab" aria-controls="messages" aria-selected="false">D. Filigresia</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="settings-tab1" data-toggle="tab" href="#settings1"
                                            role="tab" aria-controls="settings" aria-selected="false">File</a>
                                    </li>
                                </ul>
                                <div class="tab-content">
                                    <div class="tab-pane active" id="home1" role="tabpanel" aria-labelledby="home-tab">
                                        <br>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Direccion</label>
                                            <input id="mdMieDir" name="mdMieDir" type="text" class="form-control"
                                                tabindex="3">
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Telefono</label>
                                            <input id="mdMieTelf" name="mdMieTelf" type="text" class="form-control"
                                                tabindex="4">
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Carnet de Identidad</label>
                                            <input id="mdMieCI" name="mdMieCI" type="text" class="form-control"
                                                tabindex="6">
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Sexo</label>
                                            <select name="mdMieSexo" id="mdMieSexo" class="form-control" tabindex="7">
                                                <option>-- ESCOJA UNA OPCION --</option>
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

                                    <div class="tab-pane" id="profile1" role="tabpanel" aria-labelledby="profile-tab">
                                        <br>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Estado Civil</label>
                                            <select name="mdMieEciv" id="mdMieEciv" class="form-control" tabindex="5">
                                                <option>-- ESCOJA UNA OPCION --</option>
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
                                            <input id="mdMieFnac" name="mdMieFnac" type="date" class="form-control"
                                                tabindex="8">
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Lugar de Nacimiento</label>
                                            <input id="mdMieLnac" name="mdMieLnac" type="text" class="form-control"
                                                tabindex="9">
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Familia</label>
                                            <select name="mdMieCfam" id="mdMieCfam" class="mdMieCfam form-control"
                                                tabindex="15">
                                                {{-- <option value="{{ $familia['mdFamCfam'] }}">{{ $familia['mdFamDfam'] }}</option> --}}
                                                @foreach ($familia as $f)
                                                    <option value="{{ $f['mdFamCfam'] }}">{{ $f['mdFamDfam'] }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Parientes</label>
                                            <input id="mdMieParen" name="mdMieParen" type="text" class="form-control"
                                                tabindex="18">
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="messages1" role="tabpanel"
                                        aria-labelledby="messages-tab">
                                        <br>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Fecha de Conversion</label>
                                            <input id="mdMieFConv" name="mdMieFConv" type="date" class="form-control"
                                                tabindex="10">
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Lugar de Conversion</label>
                                            <input id="mdMieLConv" name="mdMieLConv" type="text" class="form-control"
                                                tabindex="11">
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Fecha de Bautizo</label>
                                            <input id="mdMieFBau" name="mdMieFBau" type="date" class="form-control"
                                                tabindex="12">
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Lugar de Bautizo</label>
                                            <input id="mdMieLBau" name="mdMieLBau" type="text" class="form-control"
                                                tabindex="13">
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Clasificacion</label>
                                            <select name="mdMieClas" id="mdMieClas" class="form-control" tabindex="14">
                                                <option>--Escoja la clasificacion --</option>
                                                @foreach ($clasificacion as $clas)
                                                    <option value="{{ $clas['maCatClas'] }}">{{ $clas['maCatNcat'] }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input mdMieHabLen" type="checkbox" value=""
                                                    id="mdMieHabLen" name="mdMieHabLen" tabindex="19">
                                                <label class="form-check-label" for="mdMieHabLen">
                                                    Habla en Lenguas
                                                </label>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input mdMieBauES" type="checkbox" value=""
                                                    id="mdMieBauES" name="mdMieBauES" tabindex="19">
                                                <label class="form-check-label" for="mdMieBauES">
                                                    Bautizo en Espiritu
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="settings1" role="tabpanel"
                                        aria-labelledby="settings-tab">
                                        ...
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Observaciones:</label>
                                    <textarea id="mdMieObs" name="mdMieObs" class="form-control" aria-label="Notas" tabindex="16"></textarea>
                                </div>
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input mdMieBaja" type="checkbox" value="" id="mdMieBaja"
                                            name="mdMieBaja" tabindex="20">
                                        <label class="form-check-label" for="mdMieBaja">
                                            Baja
                                        </label>
                                    </div>
                                </div>
                                <a href="/mdfam/{{ $mdfam->mdFamCfam }}/edit" class="btn btn-secondary"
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
                    <h3>ACTUALIZAR KARDEX MEMBRESIA</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="mediumBody">
                    <div>
                        <!---the result to be displayed apply here--->
                        <div class="box box-success">
                            <form action="/mdfam/updatemie/{{ $m->mdMieCmie ?? ' ' }}" method="POST">
                                @csrf
                                @method('PUT')
                                {{-- <div class="mb-3">
                                    <label for="" class="form-label">Buscar membresia existente</label>
                                    <select name="LmgGrpMieCmie" id="LmgGrpMieCmie" class="LmgGrpMieCmie form-control"
                                        tabindex="2">
                                        <option>--Escoja un nombre de la membresia --</option>
                                        @foreach ($miembros as $c)
                                            <option value="{{ $c['mdMieCmie'] }}">{{ $c['mdMieNmie'] }}</option>
                                        @endforeach
                                    </select>
                                </div> --}}
                                <div class="mb-3">
                                    <label for="" class="form-label">Código</label>
                                    <input id="lmdMieCmie" name="lmdMieCmie" type="text" class="form-control"
                                        tabindex="1" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Nombre</label>
                                    <input id="lmdMieNmie" name="lmdMieNmie" type="text" class="form-control"
                                        tabindex="2">
                                </div>

                                <ul class="nav nav-tabs" id="myTab" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab"
                                            aria-controls="home" aria-selected="true">Referencias</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile"
                                            role="tab" aria-controls="profile" aria-selected="false">Datos Person.</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="messages-tab" data-toggle="tab" href="#messages"
                                            role="tab" aria-controls="messages" aria-selected="false">D. Filigresia</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="settings-tab" data-toggle="tab" href="#settings"
                                            role="tab" aria-controls="settings" aria-selected="false">File</a>
                                    </li>
                                </ul>
                                <div class="tab-content">
                                    <div class="tab-pane" id="home" role="tabpanel" aria-labelledby="home-tab">
                                        <!-- ENTRADA LISTAS DE PRECIOS AUXILIARES -->
                                        <br>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Direccion</label>
                                            <input id="lmdMieDir" name="lmdMieDir" type="text" class="form-control"
                                                tabindex="3">
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Telefono</label>
                                            <input id="lmdMieTelf" name="lmdMieTelf" type="text" class="form-control"
                                                tabindex="4">
                                        </div>

                                        <div class="mb-3">
                                            <label for="" class="form-label">Carnet de Identidad</label>
                                            <input id="lmdMieCI" name="lmdMieCI" type="text" class="form-control"
                                                tabindex="6">
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Sexo</label>
                                            <select name="lmdMieSexo" id="lmdMieSexo" class="form-control" tabindex="7">
                                                <option>-- ESCOJA UNA OPCION --</option>
                                                <option value="MASCULINO">MASCULINO</option>
                                                <option value="FEMENINO">FEMENINO</option>

                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Email</label>
                                            <input id="lmdMieEmail" name="lmdMieEmail" type="text" class="form-control"
                                                tabindex="17">
                                        </div>

                                    </div>
                                    <div class="tab-pane" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                                        <br>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Estado Civil</label>
                                            <select name="lmdMieEciv" id="lmdMieEciv" class="form-control" tabindex="5">
                                                <option>-- ESCOJA UNA OPCION --</option>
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
                                            <input id="lmdMieFnac" name="lmdMieFnac" type="date" class="form-control"
                                                tabindex="8">
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Lugar de Nacimiento</label>
                                            <input id="lmdMieLnac" name="lmdMieLnac" type="text" class="form-control"
                                                tabindex="9">
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Familia</label>
                                            <select name="lmdMieCfam" id="lmdMieCfam" class="lmdMieCfam form-control"
                                                tabindex="15">
                                                {{-- <option value="{{ $familia['mdFamCfam'] }}">{{ $familia['mdFamDfam'] }}</option> --}}
                                                @foreach ($familia as $f)
                                                    <option value="{{ $f['mdFamCfam'] }}">{{ $f['mdFamDfam'] }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Parientes</label>
                                            <input id="lmdMieParen" name="lmdMieParen" type="text" class="form-control"
                                                tabindex="18">
                                        </div>

                                    </div>
                                    <div class="tab-pane" id="messages" role="tabpanel"
                                        aria-labelledby="messages-tab">
                                        <br>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Fecha de Conversion</label>
                                            <input id="lmdMieFConv" name="lmdMieFConv" type="date" class="form-control"
                                                tabindex="10">
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Lugar de Conversion</label>
                                            <input id="lmdMieLConv" name="lmdMieLConv" type="text" class="form-control"
                                                tabindex="11">
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Fecha de Bautizo</label>
                                            <input id="lmdMieFBau" name="lmdMieFBau" type="date" class="form-control"
                                                tabindex="12">
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Lugar de Bautizo</label>
                                            <input id="lmdMieLBau" name="lmdMieLBau" type="text" class="form-control"
                                                tabindex="13">
                                        </div>

                                        <div class="mb-3">
                                            <label for="" class="form-label">Clasificacion</label>
                                            <select name="lmdMieClas" id="lmdMieClas" class="form-control" tabindex="14">
                                                <option>--Escoja la clasificacion --</option>
                                                @foreach ($clasificacion as $clas)
                                                    <option value="{{ $clas['maCatClas'] }}">{{ $clas['maCatNcat'] }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">

                                            <div class="form-check form-switch">
                                                <input class="form-check-input mdMieHabLen" type="checkbox" value=""
                                                    id="lmdMieHabLen" name="lmdMieHabLen" tabindex="19">
                                                <label class="form-check-label" for="mdMieHabLen">
                                                    Habla en Lenguas
                                                </label>
                                            </div>

                                        </div>
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input mdMieBauES" type="checkbox" value=""
                                                    id="lmdMieBauES" name="lmdMieBauES" tabindex="19">
                                                <label class="form-check-label" for="mdMieBauES">
                                                    Bautizo en Espiritu
                                                </label>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="tab-pane" id="settings" role="tabpanel"
                                        aria-labelledby="settings-tab">
                                        ...
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Observaciones:</label>
                                    <textarea id="lmdMieObs" name="lmdMieObs" class="form-control" aria-label="Notas" tabindex="16"></textarea>
                                </div>

                                <div class="mb-3">

                                    <div class="form-check">
                                        <input class="form-check-input mdMieBaja" type="checkbox" value="" id="lmdMieBaja"
                                            name="lmdMieBaja" tabindex="20">
                                        <label class="form-check-label" for="mdMieBaja">
                                            Baja
                                        </label>
                                    </div>

                                </div>
                                <a href="/mdfam/{{ $mdfam->mdFamCfam }}/edit" class="btn btn-secondary">Cancelar</a>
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

@stop

@section('js')

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if (session('createdmie') == 'ok')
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
                title: 'Familia actualizada, correctamente...!',
                showConfirmButton: false,
                timer: 1500
            })
        </script>
    @endif
    @if (session('updatemie') == 'ok')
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
    @if (session('deletedmie') == 'ok')
        <script>
            Swal.fire(
                'Eliminado!',
                'Registro de membresia eliminado permanentemente.',
                'success'
            )
        </script>
    @endif
    <script type="text/javascript">
        $(document).ready(function() {
            $('#mdfamie').DataTable({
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
        $(document).on('change', '#mgGrpMieCmie', function(e) {
            var id = e.target.value;
            console.log('codigo seleccion cate ', id);
            $.get('{{ url('get_mie') }}/' + id, function(data) {

                console.log('respuesta: ', data);
                $.each(data, function(index, value) {
                    $('#mdMieCmie').val(value.mdMieCmie);
                    $('#mdMieNmie').val(value.mdMieNmie);
                    $('#mdMieDir').val(value.mdMieDir);
                    $('#mdMieTelf').val(value.mdMieTelf);
                    $('#mdMieEciv').val(value.mdMieEciv);
                    $('#mdMieCI').val(value.mdMieCI);
                    $('#mdMieSexo').val(value.mdMieSexo);
                    $('#mdMieFnac').val(value.mdMieFnac);
                    $('#mdMieLnac').val(value.mdMieLnac);
                    $('#mdMieFConv').val(value.mdMieFConv);
                    $('#mdMieLConv').val(value.mdMieLConv);
                    $('#mdMieFBau').val(value.mdMieFBau);
                    $('#mdMieLBau').val(value.mdMieLBau);
                    $('#mdMieHabLen').val(value.mdMieHabLen);
                    $('#mdMieBauES').val(value.mdMieBauES);
                    $('#mdMieClas').val(value.mdMieClas);
                    $('#mdMieCfam').val(value.mdMieCfam);
                    $('#mdMieObs').val(value.mdMieObs);
                    $('#mdMieBaja').val(value.mdMieBaja);
                    $('#mdMieEmail').val(value.mdMieEmail);
                    $('#mdMieParen').val(value.mdMieParen);

                });
            });
        });
        $(document).on('click', '#editar', function(event) {
            event.preventDefault();
            // let href = $(this).attr('data-attr');
            var id = $(this).data('id');
            $('#mdMieCmie').val(id);
            //             var cod = $('#mdMieCmie').val();
            // alert(cod);
            $.ajax({
                url: "{{ route('mdfam.edit_mie') }}",
                data: "id=" + id + "&_token={{ csrf_token() }}",
                dataType: "json",
                method: "POST",
                success: function(result) {

                    console.log(result);
                    $('#lmdMieCmie').val(result.mdMieCmie);
                    $('#lmdMieNmie').val(result.mdMieNmie);
                    $('#lmdMieDir').val(result.mdMieDir);
                    $('#lmdMieTelf').val(result.mdMieTelf);
                    $('#lmdMieEciv').val(result.mdMieEciv);
                    $('#lmdMieCI').val(result.mdMieCI);
                    $('#lmdMieSexo').val(result.mdMieSexo);
                    $('#lmdMieFnac').val(result.mdMieFnac);
                    $('#lmdMieLnac').val(result.mdMieLnac);
                    $('#lmdMieFConv').val(result.mdMieFConv);
                    $('#lmdMieLConv').val(result.mdMieLConv);
                    $('#lmdMieFBau').val(result.mdMieFBau);
                    $('#lmdMieLBau').val(result.mdMieLBau);
                    $('#lmdMieHabLen').val(result.mdMieHabLen);
                    $('#lmdMieBauES').val(result.mdMieBauES);
                    $('#lmdMieClas').val(result.mdMieClas);
                    $('#lmdMieCfam').val(result.mdMieCfam);
                    $('#lmdMieObs').val(result.mdMieObs);
                    $('#lmdMieBaja').val(result.mdMieBaja);
                    $('#lmdMieEmail').val(result.mdMieEmail);
                    $('#lmdMieParen').val(result.mdMieParen);

                },
                fail: function() {},
                beforeSend: function() {}
            });
        });
        $(document).on('click', '#nuevo', function(event) {
            event.preventDefault();
            // let href = $(this).attr('data-attr');
            var id = $(this).data('id');
            $('#mdMieCfam').val(id);

        });
    </script>
@stop
