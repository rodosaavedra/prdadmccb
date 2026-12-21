@extends('adminlte::page')

@section('title', 'CRUD con Laravel 8')

@section('content_header')
   <h1>Crear Entidad Personas</h1>
@stop

@section('content')

<form action="/mdper" method="POST">
  @csrf
  <div class="mb-3">
    <label for="" class="form-label">Código</label>
    <input id="mdPerCPer" name="mdPerCPer" type="text" class="form-control" tabindex="1">
  </div>
  <div class="mb-3">
    <label for="" class="form-label">Nombres</label>
    <input id="mdPerNomb" name="mdPerNomb" type="text" class="form-control" tabindex="2">
  </div>
  <div class="mb-3">
    <label for="" class="form-label">Ap. Paterno</label>
    <input id="mdPerAPat" name="mdPerAPat" type="text" class="form-control" tabindex="3">
  </div>
  <div class="mb-3">
    <label for="" class="form-label">Ap. Materno</label>
    <input id="mdPerAMat" name="mdPerAMat" type="text" class="form-control" tabindex="3">
  </div>
  <div class="mb-3">
    <label for="" class="form-label">Ap. Casada</label>
    <input id="mdPerACas" name="mdPerACas" type="text" class="form-control" tabindex="2">
  </div>
  <div class="mb-3">
    <label for="" class="form-label">Carnet de identidad</label>
    <input id="mdPerCI" name="mdPerCI" type="text" class="form-control" tabindex="3">
  </div>
  <div class="mb-3">
    <label for="" class="form-label">Fecha de nacimiento</label>
    <input id="mdPerFnac" name="mdPerFnac" type="date" class="form-control" tabindex="3">
  </div>
  <div class="mb-3">
    <label for="" class="form-label">Lugar de nacimiento</label>
    <input id="mdPerLnac" name="mdPerLnac" type="text" class="form-control" tabindex="3">
  </div>
  <div class="mb-3">
    <label for="" class="form-label">Sexo</label>
    <select name="mdPerSexo" id="mdPerSexo" class="form-control" tabindex="6">
        <option>-- ESCOJA UNA OPCION --</option>
        <option value="MASCULINO">MASCULINO</option>
        <option value="FEMENINO">FEMENINO</option>

    </select>
  </div>
  <a href="/mdper" class="btn btn-secondary" tabindex="5">Cancelar</a>
  <button type="submit" class="btn btn-primary" tabindex="4">Guardar</button>
</form>

@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('js')
@stop
