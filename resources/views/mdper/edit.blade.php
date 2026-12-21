@extends('adminlte::page')

@section('title', 'Administrator')

@section('content_header')
    <h1>Editar Entidad personas</h1>
@stop

@section('content')
   <form action="/mdper/{{$mdper->mdPerCPer}}" method="POST">
   @csrf
   @method('PUT')
  <div class="mb-3">
    <label for="" class="form-label">Código</label>
    <input id="mdPerCPer" name="mdPerCPer" type="text" class="form-control" value="{{$mdper->mdPerCPer}}">
  </div>
  <div class="mb-3">
    <label for="" class="form-label">Nombre</label>
    <input id="mdPerNomb" name="mdPerNomb" type="text" class="form-control" value="{{$mdper->mdPerNomb}}">
  </div>
  <div class="mb-3">
    <label for="" class="form-label">Paterno</label>
    <input id="mdPerAPat" name="mdPerAPat" type="text" class="form-control" value="{{$mdper->mdPerAPat}}">
  </div>
  <div class="mb-3">
    <label for="" class="form-label">Materno</label>
    <input id="mdPerAMat" name="mdPerAMat" type="text" class="form-control" value="{{$mdper->mdPerAMat}}">
  </div>

  <div class="mb-3">
    <label for="" class="form-label">Ap. Casada</label>
    <input id="mdPerACas" name="mdPerACas" type="text" class="form-control"  value="{{$mdper->mdPerACas}}">
  </div>
  <div class="mb-3">
    <label for="" class="form-label">Carnet de identidad</label>
    <input id="mdPerCI" name="mdPerCI" type="text" class="form-control"  value="{{$mdper->mdPerCI}}">
  </div>
  <div class="mb-3">
    <label for="" class="form-label">Fecha de nacimiento</label>
    <input id="mdPerFnac" name="mdPerFnac" type="date" class="form-control"  value="{{$mdper->mdPerFnac}}">
  </div>
  <div class="mb-3">
    <label for="" class="form-label">Lugar de nacimiento</label>
    <input id="mdPerLnac" name="mdPerLnac" type="text" class="form-control"  value="{{$mdper->mdPerLnac}}">
  </div>
  <div class="mb-3">
    <label for="" class="form-label">Sexo</label>
    <select name="mdPerSexo" id="mdPerSexo" class="form-control" tabindex="6">
        <option  value="{{$mdper->mdPerSexo}}"> {{$mdper->mdPerSexo}}</option>
        <option value="MASCULINO">MASCULINO</option>
        <option value="FEMENINO">FEMENINO</option>

    </select>
  </div>
  <a href="/mdper" class="btn btn-secondary">Cancelar</a>
  <button type="submit" class="btn btn-primary">Guardar</button>
</form>
@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('js')
@stop
