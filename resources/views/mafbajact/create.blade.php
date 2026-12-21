@extends('adminlte::page')

@section('title', 'Personal create')

@section('content_header')
    <section class="content-header">
        <h1>
        Personal
        </h1>
        <ol class="breadcrumb">
        <li><a href="{{route('persona.index')}}"><i class="fa fa-home"></i>&nbsp; Principal</a></li>        
        </ol>
    </section>
@stop

@section('content')
<div class="row">
    <div class="col-md-6">
        <form action="{{route('persona.store')}}" method="POST">
            {{-- AGREGA UN IMPUT OCULTO CON NOMBRE LLAMADO TOCKEN --}} 
            @csrf        
    
            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title">Registrar Personal</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="agencia">Nombres</label>
                                <input type="text" name="Nombres" class="form-control" value="{{old('Nombres')}}" placeholder="Ingrese el nombre">
                                @error('Nombres')
                                    <br>
                                    <small style="color:#FF0000">*{{$message}}</small>
                                    <br>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="contacto">Apellido Paterno</label>
                                <input type="text" name="ApPaterno" class="form-control" value="{{old('ApPaterno')}}" placeholder="Ingrese el apellido paterno">
                                @error('ApPaterno')
                                    <br>
                                    <small style="color:#FF0000">*{{$message}}</small>
                                    <br>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="telefono">Apellido Materno</label>
                                <input type="text" name="ApMaterno" class="form-control" value="{{old('ApMaterno')}}" placeholder="Ingrese el apellido materno">
                                @error('ApMaterno')
                                    <br>
                                    <small style="color:#FF0000">*{{$message}}</small>
                                    <br>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="telefono">Cargo</label>
                                <input type="text" name="Cargo" class="form-control" value="{{old('Cargo')}}" placeholder="Ingrese la cargo">
                                @error('Cargo')
                                    <br>
                                    <small style="color:#FF0000">*{{$message}}</small>
                                    <br>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="telefono">Documento de Identidad</label>
                                <input type="text" name="DocumentoIdentidad" class="form-control" value="{{old('DocumentoIdentidad')}}" placeholder="Ingrese el documento de identidad">
                                @error('DocumentoIdentidad')
                                    <br>
                                    <small style="color:#FF0000">*{{$message}}</small>
                                    <br>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="telefono">Dirección</label>
                                <input type="text" name="Direccion" class="form-control" value="{{old('Direccion')}}" placeholder="Ingrese la dirección">
                                @error('Direccion')
                                    <br>
                                    <small style="color:#FF0000">*{{$message}}</small>
                                    <br>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="telefono">Email</label>
                                <input type="text" name="Email" class="form-control" value="{{old('Email')}}" placeholder="Ingrese la email">
                                @error('Email')
                                    <br>
                                    <small style="color:#FF0000">*{{$message}}</small>
                                    <br>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="telefono">Celular</label>
                                <input type="text" name="Celular" class="form-control" value="{{old('Celular')}}" placeholder="Ingrese el celular">
                                @error('Celular')
                                    <br>
                                    <small style="color:#FF0000">*{{$message}}</small>
                                    <br>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="telefono">Teléfono</label>
                                <input type="text" name="Telefono" class="form-control" value="{{old('Telefono')}}" placeholder="Ingrese el teléfono">
                                @error('Telefono')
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