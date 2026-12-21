@extends('adminlte::page')

@section('title', 'Personal | Transportes Ocaña')

@section('content_header')
    <section class="content-header">        
            <h1>
                Personas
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
        @csrf       
        <div class="card card-info">
            <div class="card-header">
                <h3 class="card-title">Datos de la Persona </h3>
            </div>
            <div class="row">
                <div class="card-header">
                    <p><strong>Agencia: </strong>{{$persona->Nombres}}</p>
                    <p><strong>Contacto: </strong>{{$persona->ApPaterno}}</p>
                    <p><strong>Teléfono: </strong>{{$persona->ApMaterno}}</p>
                    <p><strong>Teléfono: </strong>{{$persona->Cargo}}</p>
                    <p><strong>Teléfono: </strong>{{$persona->DocumentoIdentidad}}</p>
                    <p><strong>Teléfono: </strong>{{$persona->Direccion}}</p>
                    <p><strong>Teléfono: </strong>{{$persona->Email}}</p>
                    <p><strong>Teléfono: </strong>{{$persona->Celular}}</p>
                    <p><strong>Teléfono: </strong>{{$persona->Telefono}}</p>
                    <p><strong>Estado: </strong>{{$persona->Estado == 1 ? "Activo": "Inactivo" }}</p>
                    <p><strong>Creado por: </strong>{{$persona->usuario}}</p>
                    <p><strong>Creado el: </strong>{{$persona->creado}}</p>
                </div>
            </div>
            
        </div>
    </div>
</div>    
@endsection