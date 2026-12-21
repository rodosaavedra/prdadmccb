@extends('adminlte::page')

@section('title', 'Actualizar Rol | Transportes Ocaña')

@section('content_header')
  <section class="content-header">
    <h1>
        Roles
    </h1>
    <ol class="breadcrumb">
      <li><a href="{{route('roles.index')}}"><i class="fa fa-home"></i>&nbsp; Principal</a></li>
      <li class="active ml-2"><a href="{{ route('roles.create') }}">Crear nuevo</a></li>
    </ol>
  </section>
@stop

@section('content')
<div class="row">
    <div class="col-md-6">
        {{-- <h1>En esta página podras editar los datos del Cliente</h1> --}}
        <form action="{{route('roles.update', $rol)}}" method="post">
            {{-- AGREGA UN IMPUT OCULTO CON NOMBRE LLAMADO TOCKEN --}}
            @csrf   
            @method('put')
            <div class="card card-info">

                <div class="card-header">
                    <h3 class="card-title">Editar</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="nombre">Nombre</label>
                                <input type="text" name="nombre" class="form-control" value="{{old('nombre', $rol->nombre)}}">
                                @error('nombre')
                                    <br>
                                    <small>*{{$message}}</small>
                                    <br>
                                @enderror
                            </div>
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i>&nbsp;&nbsp; Actualizar</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection