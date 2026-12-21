@extends('adminlte::page')

@section('title', 'Comprobante N° {{$item->NumeroComprobante}} | Transportes Ocaña')

@section('content_header')
  <section class="content-header">
    <h1>
      Comprobantes
    </h1>
    <ol class="breadcrumb">
      <li><a href="{{route('comprobante.index')}}"><i class="fa fa-home"></i>&nbsp; Principal</a></li>
      <li class="active ml-2"><a href="{{ route('comprobante.create') }}">Crear nuevo</a></li>
    </ol>
  </section>
@stop

@section('content')
<div class="row">
    <div class="col-md-6">
        @csrf       
        <div class="card card-info">
            <div class="card-header">
                <h3 class="card-title">Comprobante N° {{$item->NumeroComprobante}}</h3>
            </div>
            <div class="row">
                <div class="card-header">
                    <table>
                      <tr>
                        <th>Tipo de Comprobante:</th>
                        <td>{{ $tipoComprobante}}</td>
                      </tr>
                      <tr>
                        <th>Fecha:</th>
                        <td>{{$item->Fecha}}</td>
                      </tr>
                      <tr>
                        <th>Monto:</th>
                        <td>{{$item->Monto}}</td>
                      </tr>
                      <tr>
                        <th>Moneda:</th>
                        <td>{{$moneda->Moneda	}}</td>
                      </tr>
                      <tr>
                        <th>Recibido de:</th>
                        <td>{{$item->RecicbiDe}}</td>
                      </tr>
                      <tr>
                        <th>Por concepto de:</th>
                        <td>{{$item->PorConceptoDe}}</td>
                      </tr>
                      <tr>
                        <th>Tipo de Pago:</th>
                        <td>{{$tipoPago}}</td>
                      </tr>

                      <tr>
                        <th>N° Cheque:</th>
                        <td>{{$item->NumeroBanco}}</td>
                      </tr>
                      <tr>
                        <th>Banco:</th>
                        <td>{{$item->NombreBanco}}</td>
                      </tr>

                      <tr>
                        <th>Creado por:</th>
                        <td>{{$usuario}}</td>
                      </tr>
                      <tr>
                        <th>Creado en:</th>
                        <td>{{!empty($item->created_at) ? date("d/m/Y H:i:s", strtotime($item->created_at)) : ""}}</td>
                      </tr>
                    </table>
                </div>
            </div>
            
        </div>
    </div>
</div>
@endsection