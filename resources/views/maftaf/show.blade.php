@extends('adminlte::page')

@section('title', 'Personal | Transportes Ocaña')

@section('content_header')
    <section class="content-header">
            <h1>
                Personas
            </h1>
            <ol class="breadcrumb">
            <li><a href="{{route('maftaf.index')}}"><i class="fa fa-home"></i>&nbsp; Principal</a></li>
            <li class="active ml-2"><a href="{{ route('maftaf.create') }}">Crear nuevo</a></li>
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
            @php
                //dd($maftaf);
            @endphp
            <div class="row">
                <div class="card-header">
                    <p><strong>Agencia: </strong>{{$maftaf->Nombres}}</p>
                    <p><strong>Contacto: </strong>{{$maftaf->Descrip}}</p>
                    <p><strong>Estado: </strong>{{$maftaf->mafTAFBaja == 0 ? "Activo": "Inactivo" }}</p>
                    <p><strong>Creado por: </strong>{{$maftaf->usuario}}</p>
                    <p><strong>Creado el: </strong>{{$maftaf->creado}}</p>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
