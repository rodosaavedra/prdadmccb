@extends('adminlte::page')

@section('title', 'Personal | Transportes Ocaña')

@section('content_header')
<section class="content-header">
    <h1>
        Personal
    </h1>
    <ol class="breadcrumb">
      <li><a href="{{route('persona.index')}}"><i class="fa fa-home"></i>&nbsp; Principal</a></li>
      <li class="active ml-2"><a href="{{ route('persona.create') }}">Crear nuevo</a></li>
    </ol>
  </section>    
@stop

@section('content')
<div class="row">
    <div class="col-md-6">
        <form action="{{route('persona.update', $persona)}}" method="post">
            @csrf        

            @method('put')
            <input type="hidden" name="id" value="{{ $persona->id }}">
            <div class="card card-info">

                <div class="card-header">
                    <h3 class="card-title">Editar Persona</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="Agencia">Nombres</label>
                                <input type="text" name="Nombres" class="form-control" value="{{old('Nombres', $persona->Nombres)}}">
                                @error('Nombres')
                                    <br>
                                    <small style="color:#FF0000">*{{$message}}</small>
                                    <br>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="Contacto">Apellido Paterno</label>
                                <input type="text" name="ApPaterno" class="form-control" value="{{old('ApPaterno', $persona->ApPaterno)}}">
                                @error('ApPaterno')
                                    <br>
                                    <small style="color:#FF0000">*{{$message}}</small>
                                    <br>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="Telefono">Apellido Materno</label>
                                <input type="text" name="ApMaterno" class="form-control" value="{{old('ApMaterno', $persona->ApMaterno)}}">
                                @error('ApMaterno')
                                    <br>
                                    <small style="color:#FF0000">*{{$message}}</small>
                                    <br>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="Telefono">Cargo</label>
                                <input type="text" name="Cargo" class="form-control" value="{{old('Cargo', $persona->Cargo)}}">
                                @error('Cargo')
                                    <br>
                                    <small style="color:#FF0000">*{{$message}}</small>
                                    <br>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="Telefono">Documento de Identidad</label>
                                <input type="text" name="DocumentoIdentidad" class="form-control" value="{{old('DocumentoIdentidad', $persona->DocumentoIdentidad)}}">
                                @error('DocumentoIdentidad')
                                    <br>
                                    <small style="color:#FF0000">*{{$message}}</small>
                                    <br>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="Telefono">Dirección</label>
                                <input type="text" name="Direccion" class="form-control" value="{{old('Direccion', $persona->Direccion)}}">
                                @error('Direccion')
                                    <br>
                                    <small style="color:#FF0000">*{{$message}}</small>
                                    <br>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="Telefono">Email</label>
                                <input type="text" name="Email" class="form-control" value="{{old('Email', $persona->Email)}}">
                                @error('Email')
                                    <br>
                                    <small style="color:#FF0000">*{{$message}}</small>
                                    <br>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="Telefono">Celular</label>
                                <input type="text" name="Celular" class="form-control" value="{{old('Cargo', $persona->Celular)}}">
                                @error('Celular')
                                    <br>
                                    <small style="color:#FF0000">*{{$message}}</small>
                                    <br>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="Telefono">Telefono</label>
                                <input type="text" name="Telefono" class="form-control" value="{{old('Telefono', $persona->Telefono)}}">
                                @error('Telefono')
                                    <br>
                                    <small style="color:#FF0000">*{{$message}}</small>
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