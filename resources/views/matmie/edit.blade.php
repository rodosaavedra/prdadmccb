@extends('adminlte::page')

@section('title', 'CRUD con Laravel 8')

@section('content_header')
    <h1>Editar tipo de membresia</h1>
@stop

@section('content')
    <form action="/matmie/{{ $matmie->maTMieCodTM }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="" class="form-label">Código</label>
            <input id="maTMieCodTM" name="maTMieCodTM" type="text" class="form-control" value="{{ $matmie->maTMieCodTM }}">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Nombre</label>
            <input id="mmaTMieNomTM" name="maTMieNomTM" type="text" class="form-control" value="{{ $matmie->maTMieNomTM }}">
        </div>

        <a href="/matmie" class="btn btn-secondary">Cancelar</a>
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
