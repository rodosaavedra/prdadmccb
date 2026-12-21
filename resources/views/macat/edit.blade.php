@extends('adminlte::page')

@section('title', 'CRUD con Laravel 8')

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
    <label for="" class="form-label">Descripción</label>
    <input id="mdPerNomb" name="mdPerNomb" type="text" class="form-control" value="{{$mdper->mdPerNomb}}">
  </div>
  <div class="mb-3">
    <label for="" class="form-label">Cantidad</label>
    <input id="mdPerAPat" name="mdPerAPat" type="text" class="form-control" value="{{$mdper->mdPerAPat}}">
  </div>
  <div class="mb-3">
    <label for="" class="form-label">Precio</label>
    <input id="mdPerAMat" name="mdPerAMat" type="text" step="any" class="form-control" value="{{$mdper->mdPerAMat}}">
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
