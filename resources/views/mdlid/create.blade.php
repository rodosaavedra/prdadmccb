@extends('adminlte::page')

@section('title', 'Administrador')

@section('content_header')
    <h1>Asignar nuevos lideres</h1>
@stop

@section('content')

    <form action="/mdlid" method="POST">
        @csrf
        <div class="mb-3">
            <label for="" class="form-label">Código</label>
            <input id="mdLidClid" name="mdLidClid" type="text" class="form-control" tabindex="1" readonly>
        </div>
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
            <input id="mdLidCurGrp" name="mdLidCurGrp" type="text" class="form-control" tabindex="3">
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
                <input class="form-check-input" type="checkbox" value="" id="mdLidBaja" name="mdLidBaja">
                <label class="form-check-label" for="mdLidBaja">
                    Baja
                </label>
            </div>

        </div>
        <div class="mb-3">
            <div class="form-check">
                <input class="form-check-input mdLidActi" type="checkbox" value="" id="mdLidActi" name="mdLidActi">
                <label class="form-check-label" for="mdLidActi">
                    Activo
                </label>
            </div>
        </div>
        <a href="/mdlid/{{ $dep->maDepCdep }}/edit" class="btn btn-secondary" tabindex="21">Cancelar</a>
        <button type="submit" class="btn btn-primary" tabindex="4">Guardar</button>
    </form>
@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
    {{-- <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" /> --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

@stop

@section('js')

    {{-- <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script> --}}
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    {{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script> --}}
    <script type="text/javascript">
        $(document).ready(function() {
            $('.mdLidCmie').select2()
            $('.deptos').select2()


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
