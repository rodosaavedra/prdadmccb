@extends('adminlte::page')

@section('title', 'Registro Usuario | Transportes Ocaña')

@section('content_header')
  <section class="content-header">
    <h1>
      Usuarios
    </h1>
    <ol class="breadcrumb">
      <li><a href="{{route('usuario.index')}}"><i class="fa fa-home"></i>&nbsp; Principal</a></li>
      <li class="ml-2 active"><a href="{{ route('usuario.create') }}">Crear nuevo</a></li>
    </ol>
  </section>
@stop

@section('content')
<div class="row">
    <div class="col-md-6">
    <form action="{{route('usuario.store')}}" method="POST">
        @csrf

        <div class="card card-info">

            <div class="card-header">
                <h3 class="card-title">Registrar Usuario</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="name">Nombre</label>
                            <input type="text" name="name" class="form-control" value="{{old('name')}}" placeholder="Ingrese el Nombre de usuario">
                            @error('name')
                                <br>
                                <small style="color:#FF0000">*{{$message}}</small>
                                <br>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="text" name="email" class="form-control" value="{{old('email')}}" placeholder="Ingrese el Email">
                            @error('email')
                                <br>
                                <small style="color:#FF0000">*{{$message}}</small>
                                <br>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="text" name="password" class="form-control" value="{{old('password')}}" placeholder="Ingrese la contraseña">
                            @error('password')
                                <br>
                                <small style="color:#FF0000">*{{$message}}</small>
                                <br>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="rol">Rol</label>
                            <select name="id_rol" class="form-control select2" style="width: 100%;">
                                <option value="0">Seleccione una opción</option>
                                @foreach ($roles as $item)
                                    @if(old('id') == $item['id'])
                                        <option value="{{ old('id') }}" selected>{{ $item['nombre'] }}</option>
                                    @else
                                        <option value="{{ $item['id'] }}">{{ $item['nombre'] }} </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="rol">Región</label>
                            <select name="id_region" class="form-control select2" style="width: 100%;">
                                <option value="0">Seleccione una región</option>
                                @foreach ($regiones as $item)
                                    @if(old('id') == $item['id'])
                                        <option value="{{ old('id') }}" selected>{{ $item['name'] }}</option>
                                    @else
                                        <option value="{{ $item['id'] }}">{{ $item['name'] }} </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i>&nbsp;&nbsp; Guardar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
