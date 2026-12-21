@extends('adminlte::page')

@section('title', 'Personal | Transportes Ocaña')

@section('content_header')
    <section class="content-header">
            <h1>
                Personas
            </h1>
            <ol class="breadcrumb">
            <li><a href="{{route('mafactf.index')}}"><i class="fa fa-home"></i>&nbsp; Principal</a></li>
            <li class="ml-2 active"><a href="{{ route('mafactf.create') }}">Crear nuevo</a></li>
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
                    <p><strong>Agencia: </strong>{{$mafactf->mafActFLoc}}</p>
                    <p><strong>Contacto: </strong>{{$mafactf->mafActFIdArea}}</p>
                    <p><strong>Teléfono: </strong>{{$mafactf->mafActFIdTAF}}</p>
                    <p><strong>Teléfono: </strong>{{$mafactf->mafActFDesc}}</p>
                    <p><strong>Teléfono: </strong>{{$mafactf->mafActFColor}}</p>
                    <p><strong>Teléfono: </strong>{{$mafactf->mafActFCant}}</p>
                    <p><strong>Teléfono: </strong>{{$mafactf->mafActFObser}}</p>
                    <p><strong>Teléfono: </strong>{{$mafactf->mafActFFecha}}</p>
                    <p><strong>Teléfono: </strong>{{$mafactf->mafActFIdProv}}</p>
                    <p><strong>Estado: </strong>{{$mafactf->mafActFEstado == 1 ? "Activo": "Inactivo" }}</p>
                    <p><strong>Creado por: </strong>{{$mafactf->usuario}}</p>
                    <p><strong>Creado el: </strong>{{$mafactf->mafActFFecha}}</p>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
