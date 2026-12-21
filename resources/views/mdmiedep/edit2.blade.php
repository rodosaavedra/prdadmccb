@extends('adminlte::page')

@section('title', 'ADMIN')

@section('content_header')
    <h1>Editar filigresia de grupo</h1>
@stop

@section('content')
    <form action="/mdmiedep/{{ $mdmiedep->id }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="" class="form-label">Código depto</label>
            {{-- <input id="mdMieDepCdep" name="mdMieDepCdep" type="text" class="form-control" value="{{ $mdmiedep->depto }}"> --}}
            <select id="mdMieDepCdep" name="mdMieDepCdep" class="mdMieDepCdep form-control" tabindex="1">
                <option value="{{ $mdmiedep->mdMieDepCdep }}">{{ $mdmiedep->depto }}</option>
                @foreach ($deptos as $c)
                    <option value="{{ $c['maDepCdep'] }}">{{ $c['maDepNdep'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Código de filigresia</label>
            {{-- <input id="mdMieDepCmie" name="mdMieDepCmie" type="text" class="form-control" value="{{ $mdmiedep->persona }}"> --}}
            <select name="mdMieDepCmie" id="mdMieDepCmie" class="mdMieDepCmie form-control" tabindex="2">
                <option value="{{ $mdmiedep->mdMieDepCmie }}">{{ $mdmiedep->persona }}"</option>
                @foreach ($miembros as $c)
                    <option value="{{ $c['mdMieCmie'] }}">{{ $c['mdMieNmie'] }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="" class="form-label">Tipo membresia</label>
            <select name="mdMieDepTmie" id="mdMieDepTmie" class="form-control">
                <option value="{{ $mdmiedep->mdMieDepTmie }}">{{ $mdmiedep->mdMieDepTmie }}</option>
                <option value="ACTIVO">ACTIVO</option>
                <option value="PASIVO">PASIVO</option>

            </select>
        </div>

        <div class="mb-3">
            <label for="" class="form-label">Notas:</label>

            <textarea id="mdMieDepNotas" name="mdMieDepNotas" class="form-control" aria-label="Notas" value="{{ $mdmiedep->mdMieDepTmie }}">{{ $mdmiedep->mdMieDepTmie }}</textarea>
        </div>


        <div class="mb-3">

            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="{{ $mdmiedep->mdMieDepBaja }}" <?php echo ($mdmiedep->mdMieDepBaja == 1 ? ' checked' : '')?> id="mdMieDepBaja" name="mdMieDepBaja">
                <label class="form-check-label" for="mdMieDepBaja">
                    Baja
                </label>
            </div>

        </div>


        <a href="/mdmiedep" class="btn btn-secondary">Cancelar</a>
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
