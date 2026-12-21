@extends('adminlte::page')

@section('title', 'Cliente | Transportes Ocaña')

@section('content_header')
  <section class="content-header">
    <h1>
      Usuarios
    </h1>
    <ol class="breadcrumb">
      <li><a href="{{route('usuario.index')}}"><i class="fa fa-home"></i>&nbsp; Principal</a></li>
      <li class="active ml-2"><a href="{{ route('usuario.create') }}">Crear nuevo</a></li>
    </ol>
  </section>
@stop

@section('content')
<div class="row">
    <div class="col-md-6">
        @csrf       
        <div class="card card-info">
            <div class="card-header">
                <h3 class="card-title">Datos del Usuario</h3>
            </div>
            <div class="row">
                <div class="card-header">
                    <p><strong>Nombre: </strong>{{$usuario->name}}</p>
                    <p><strong>Email: </strong>{{$usuario->email}}</p>
                    <p><strong>Creado en: </strong>{{$usuario->created_at}}</p>
                    <p><strong>Actualizado en: </strong>{{$usuario->updated_at}}</p>          
                </div>
            </div>
            
        </div>
    </div>
</div>
@endsection