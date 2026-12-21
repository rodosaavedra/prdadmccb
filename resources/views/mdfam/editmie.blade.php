@extends('adminlte::page')

@section('title', 'ADMIN')

@section('content_header')
    <h1>Editar Entidad personas</h1>
@stop

@section('content')
    <form action="{{ route('mdfam.updatemie',["mdMieCmie" => $mdmie->mdMieCmie]) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="" class="form-label">Código</label>
            <input id="mdMieCmie" name="mdMieCmie" type="text" class="form-control" value="{{ $mdmie->mdMieCmie }}">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Nombre</label>
            <input id="mdMieNmie" name="mdMieNmie" type="text" class="form-control" value="{{ $mdmie->mdMieNmie }}">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Direccion</label>
            <input id="mdMieDir" name="mdMieDir" type="text" class="form-control" value="{{ $mdmie->mdMieDir }}">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Telefono</label>
            <input id="mdMiTelf" name="mdMieTelf" type="text" class="form-control" value="{{ $mdmie->mdMieTelf }}">
        </div>

        <div class="mb-3">
            <label for="" class="form-label">Estado Civil</label>
            <select name="mdMieEciv" id="mdMieEciv" class="form-control" tabindex="4">
                <option value="{{ $mdmie->mdMieEciv }}">{{ $mdmie->mdMieEciv }}</option>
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
            <label for="" class="form-label">Carnet de Identidad</label>
            <input id="mdMieCI" name="mdMieCI" type="text" class="form-control" value="{{ $mdmie->mdMieCI }}">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Sexo</label>
            <select name="mdMieSexo" id="mdMieSexo" class="form-control" tabindex="6">
                <option value="{{ $mdmie->mdMieSexo }}">{{ $mdmie->mdMieSexo }}</option>
                <option value="MASCULINO">MASCULINO</option>
                <option value="FEMENINO">FEMENINO</option>

            </select>
        </div>

        <div class="mb-3">
            <label for="" class="form-label">Fecha de Nacimiento</label>
            <input id="mdMieFnac" name="mdMieFnac" type="date" class="form-control" value="{{ $mdmie->mdMieFnac }}">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Lugar de Nacimiento</label>
            <input id="mdMieLnac" name="mdMieLnac" type="text" class="form-control" value="{{ $mdmie->mdMieLnac }}">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Fecha de Conversion</label>
            <input id="mdMieFConv" name="mdMieFConv" type="date" class="form-control" value="{{ $mdmie->mdMieFConv }}">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Lugar de Conversion</label>
            <input id="mdMieLConv" name="mdMieLConv" type="text" class="form-control" value="{{ $mdmie->mdMieLConv }}">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Fecha de Bautizo</label>
            <input id="mdMieFBau" name="mdMieFBau" type="date" class="form-control" value="{{ $mdmie->mdMieFBau }}">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Lugar de Bautizo</label>
            <input id="mdMieLBau" name="mdMieLBau" type="text" class="form-control" value="{{ $mdmie->mdMieLBau }}">
        </div>

        <div class="mb-3">
            <label for="" class="form-label">Clasificacion</label>
            <select name="mdMieClas" id="mdMieClas" class="form-control">
                <option value="{{ $mdmie->mdMieClas }}">{{ $mdmie['clasificacion'] }}</option>
                @foreach ($clasificacion as $clas)
                    <option value="{{ $clas['maCatClas'] }}">{{ $clas['maCatNcat'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Familia</label>
            <select name="mdMieCfam" id="mdMieCfam" class="mdMieCfam form-control">
                <option value="{{ $mdmie->mdMieCfam }}">{{ $mdmie['familia'] }}</option>
                @foreach ($familia as $f)
                <option value="{{ $f['mdFamCfam'] }}">{{ $f['mdFamDfam'] }}</option>
                @endforeach
            </select>

        </div>
        <div class="mb-3">
            <label for="" class="form-label">Observaciones:</label>

            <textarea id="mdMieObs" name="mdMieObs" class="form-control" value="{{ $mdmie->mdMieObs }}"
                aria-label="Notas"></textarea>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Email</label>
            <input id="mdMieEmail" name="mdMieEmail" type="text" class="form-control" value="{{ $mdmie->mdMieEmail }}">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Parientes</label>
            <input id="mdMieParen" name="mdMieParen" type="text" class="form-control" value="{{ $mdmie->mdMieParen }}">
        </div>
        <div class="mb-3">

            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" value="{{ $mdmie->mdMieHabLen }}" <?php echo ($mdmie->mdMieHabLen == 1 ? ' checked' : '')?> id="mdMieHabLen" name="mdMieHabLen">
                <label class="form-check-label" for="mdMieHabLen">
                    Habla en Lenguas
                </label>
            </div>

        </div>
        <div class="mb-3">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="{{ $mdmie->mdMieBauES }}" <?php echo ($mdmie->mdMieBauES == 1 ? ' checked' : '')?> id="mdMieBauES" name="mdMieBauES">
                <label class="form-check-label" for="mdMieBauES">
                    Bautizo en Espiritu
                </label>
            </div>
        </div>
        <div class="mb-3">

            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="{{ $mdmie->mdMieBaja }}" <?php echo ($mdmie->mdMieBaja == 1 ? ' checked' : '')?> id="mdMieBaja" name="mdMieBaja">
                <label class="form-check-label" for="mdMieBaja">
                    Baja
                </label>
            </div>

        </div>



        <a href="/mdfam/{{ $mdmie->mdMieCfam }}/edit" class="btn btn-secondary">Cancelar</a>
        <button type="submit" class="btn btn-primary">Guardar</button>
    </form>

@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@stop

@section('js')

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script type="text/javascript">
   $(document).ready(function() {
       $('.mdMieCfam').select2()

    })
</script>
@stop
