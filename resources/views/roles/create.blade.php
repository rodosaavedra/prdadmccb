@extends('adminlte::page')

@section('title', 'Registro Rol | Transportes Ocaña')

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
    <form action="{{route('roles.store')}}" method="POST">
        @csrf        

        <div class="card card-info">

            <div class="card-header">
                <h3 class="card-title">Registro</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="nombre">Nombre de Rol</label>
                            <input type="text" name="nombre" class="form-control" value="{{old('nombre')}}" placeholder="Ingrese el Nombre">
                            @error('nombre')
                                <br>
                                <small style="color:#FF0000">*{{$message}}</small>
                                <br>
                            @enderror
                        </div>
                        <div class="form-group">                        
                            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i>&nbsp;&nbsp; Guardar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
    </div>
</div>
@endsection