@extends('adminlte::page')

@section('title', 'Administrator')

@section('content_header')
    <h1>Editar Grupos Familiares</h1>
@stop

@section('content')
    <form action="/mggrp/{{ $mggrp->mgGrpId }}" method="POST">
        @csrf
        @method('PUT')


        <div class="mb-3">
            <label for="" class="form-label">Area</label>
            <select name="area" id="area" class="area form-control" tabindex="1">
                <option value="{{ $mggrp->mgAreaId }}">{{ $mggrp->area }}</option>
                @foreach ($areas as $c)
                    <option value="{{ $c['mgAreaId'] }}">{{ $c['mgAreaNomb'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Seccion</label>
            <select name="seccion" id="seccion" class="seccion form-control" tabindex="2">
                <option value="{{ $mggrp->mgSecId }}">{{ $mggrp->seccion }}</option>
                {{-- @foreach ($seccion as $c)
                    <option value="{{ $c['mgSecId'] }}">{{ $c['mgSecNomb'] }}</option>
                @endforeach --}}
            </select>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Zona</label>
            <select name="mgGrpIdZona" id="mgGrpIdZona" class="mgGrpIdZona form-control" tabindex="3">
                <option value="{{ $mggrp->mgZonaId }}">{{ $mggrp->zona }}</option>
                {{-- @foreach ($zonas as $c)
                    <option value="{{ $c['mgZonaId'] }}">{{ $c['mgZonaNomb'] }}</option>
                @endforeach --}}
            </select>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Código grupo</label>
            <input id="mgGrpId" name="mgGrpId" type="text" class="form-control" tabindex="4"
                value="{{ $mggrp->mgGrpId }}">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Nombre del grupo</label>
            <input id="mgGrpNomb" name="mgGrpNomb" type="text" class="form-control" tabindex="5"
                value="{{ $mggrp->mgGrpNomb }}">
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
        <div class="mb-3">
            <label for="" class="form-label">Direccion del grupo</label>
            <input id="mgGrpDir" name="mgGrpDir" type="text" class="form-control" tabindex="8"
                value="{{ $mggrp->mgGrpDir }}">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Telefono de referencia del grupo</label>
            <input id="mgGrpTelf" name="mgGrpTelf" type="text" class="form-control" tabindex="9"
                value="{{ $mggrp->mgGrpTelf }}">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Metas del grupo</label>
            <input id="mgGrpMetas" name="mgGrpMetas" type="text" class="form-control" tabindex="10"
                value="{{ $mggrp->mgGrpMetas }}">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Fecha de inicio</label>
            <input id="mgGrpFeini" name="mgGrpFeini" type="date" class="form-control" tabindex="11"
                value="{{ $mggrp->mgGrpFeini }}">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Nombre del grupo madre</label>
            <input id="mgGrpGrpMadre" name="mgGrpGrpMadre" type="text" class="form-control" tabindex="12"
                value="{{ $mggrp->mgGrpGrpMadre }}">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Dias Reunion</label>
            <select name="mgGrpDiasReu" id="mgGrpDiasReu" class="form-control" tabindex="13">
                <option value="{{ $mggrp->mgGrpDiasReu }}">{{ $mggrp->mgGrpDiasReu }}</option>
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
            <input id="mgGrpHrasReu" name="mgGrpHrasReu" type="time" class="form-control" tabindex="14"
                value="{{ $mggrp->mgGrpHrasReu }}">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Frecuencia de reunion</label>
            <select name="mgGrpFreReu" id="mgGrpFreReu" class="form-control" tabindex="15">
                <option value="{{ $mggrp->mgGrpFreReu }}">{{ $mggrp->mgGrpFreReu }}</option>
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
                <option value="{{ $mggrp->mgGrpTiGrp }}">{{ $mggrp->mgGrpTiGrp }}</option>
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
                <input class="form-check-input" type="checkbox" value="{{ $mggrp->mgGrpStatus }}" <?php echo ($mggrp->mgGrpStatus == 1 ? ' checked' : '')?> id="mgGrpStatus"
                name="mgGrpStatus" tabindex="17">
                <label class="form-check-label" for="mgGrpStatus">
                    Activo
                </label>
            </div>
        </div>

        <a href="../../mggrp" class="btn btn-secondary">Cancelar</a>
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

            $('#area').on('change', function(e) {
                var id = e.target.value;
                $.get('{{ url('get_Seccion') }}/' + id, function(data) {
                    console.log('codigo seleccion area ', id);
                    console.log('respuesta: ', data);
                    $('#seccion').empty();
                    $.each(data, function(index, value) {
                        $("#seccion").append('<option value="' + value.mgSecId + '">' +
                            value.mgSecNomb + '</option>');
                    });
                });

            });
            $('#seccion').on('change', function(e) {
                var id = e.target.value;
                $.get('{{ url('get_Zonas') }}/' + id, function(data) {
                    console.log('codigo seleccion seccion ', id);
                    console.log('respuesta: ', data);
                    $('#mgGrpIdZona').empty();
                    $.each(data, function(index, value) {
                        $("#mgGrpIdZona").append('<option value="' + value.mgZonaId + '">' +
                            value.mgZonaNomb + '</option>');
                    });
                });

            });
        })
    </script>
@stop
