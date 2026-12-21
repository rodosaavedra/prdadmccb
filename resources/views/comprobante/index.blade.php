@extends('adminlte::page')

@section('title', 'Comprobantes | Transportes Ocaña')

@section('content_header')
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Comprobantes
      </h1>
      <ol class="breadcrumb">
        <li><a href="{{route('dash.index')}}"><i class="fa fa-home"></i>&nbsp; Principal</a></li>
        <li class="active ml-2"><a href="{{ route('comprobante.create') }}">Crear nuevo</a></li>
      </ol>
    </section>
@stop

@section('content')
<div class="card card-info">
  <div class="card-header">
      <h3 class="card-title">Comprobantes</h3>
  </div>
  <div class="card-body">
    <div class="row mb-3">
        <div class="col-md-12">
            <form action="{{ route('comprobante.index') }}" method="get">
                <div class="row">
                    <div class="offset-md-1"></div>
                    <div class="col-md-2 font-weight-bold text-center">Tipo</div>
                    <div class="col-md-2 font-weight-bold text-center">Fecha</div>
                    <div class="col-md-2 font-weight-bold text-center">Número</div>
                    <div class="col-md-4 font-weight-bold text-center">Orden</div>
                    <div class="col-md-1"></div>
                </div>
                <div class="row">
                    <div class="offset-md-1"></div>
                    <div class="col-md-2">
                        <select name="TipoComprobante" class="form-control select2" style="width: 100%;">
                            <option value="0">Seleccione una opción</option>
                            @if($TipoComprobante == 1)
                                <option value="1" selected>INGRESO</option>
                                <option value="2">EGRESO</option>
                            @elseif($TipoComprobante == 2)
                                <option value="1">INGRESO</option>
                                <option value="2" selected>EGRESO</option>
                            @else
                                <option value="1">INGRESO</option>
                                <option value="2">EGRESO</option>
                            @endif
                        </select>
                    </div>
                    <div class="col-md-1">
                        <input type="text" name="FechaIni" class="form-control" style="width:95px; padding:5px; text-align:center" placeholder="Fecha Inicio" autocomplete="off" value="{{$FechaIni}}">
                    </div>
                    <div class="col-md-1">
                        <input type="text" name="FechaFin" class="form-control" style="width:95px; padding:5px; text-align:center" placeholder="Fecha Fin" autocomplete="off" value="{{$FechaFin}}">
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="NumeroComprobante" class="form-control" placeholder="N° comprobante" value="{{$NumeroComprobante}}">
                    </div>
                    <div class="col-md-2">
                        <select name="Orden" class="form-control select2" style="width:100%;">
                            <option value="0">Seleccione una opción</option>
                            @if($OrdenNum == 1)
                                <option value="1" selected>TIPO COMPROBANTE</option>
                                <option value="2">N° COMPROBANTE</option>
                                <option value="3">FECHA</option>
                            @elseif($OrdenNum == 2)
                                <option value="1">TIPO COMPROBANTE</option>
                                <option value="2" selected>N° COMPROBANTE</option>
                                <option value="3">FECHA</option>
                            @elseif($OrdenNum == 3)
                                <option value="1">TIPO COMPROBANTE</option>
                                <option value="2">N° COMPROBANTE</option>
                                <option value="3" selected>FECHA</option>
                            @else
                            <option value="1">TIPO COMPROBANTE</option>
                            <option value="2">N° COMPROBANTE</option>
                            <option value="3">FECHA</option>
                            @endif
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="Ascendente" class="form-control" style="width:100%;">
                            @if($Ascendente=="ASC")
                                <option value="DESC">DESCENDENTE</option>
                                <option value="ASC" selected>ASCENDENTE</option>
                            @elseif($Ascendente=="DESC")
                                <option value="DESC" selected>DESCENDENTE</option>
                                <option value="ASC">ASCENDENTE</option>
                            @else
                                <option value="DESC">DESCENDENTE</option>
                                <option value="ASC">ASCENDENTE</option>
                            @endif
                        </select>
                    </div>
                    <div class="col-md-1">
                        <button type="submit" class="btn btn-info btn-flat"><i class="fa fa-search"></i></button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            @if($items->count()>0)
            <table class="table table-striped table-borderer text-center">
                <thead>
                    <tr>
                        <th>Nº</th>
                        <th>Tipo</th>
                        <th>Monto</th>
                        <th>Fecha</th>
                        <th></th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @php $cont=1; @endphp
                    @foreach ($items as $item)
                        <tr>
                            <td>{{ $item->NumeroComprobante }}</td>
                            <td>{{ $item->TipoComprobante == 1 ? "INGRESO" : "EGRESO" }} </td>
                            <td>{{ $item->Monto }}</td>
                            <td>{{ !empty($item->Fecha) ? date("d/m/Y", strtotime($item->Fecha)) : "" }}</td>
                            <td>
                                <a href="{{route('comprobante.show', $item)}}" title="Ver detalles">
                                    <i class="fa fa-eye"></i>
                                </a>
                            </td>
                            <td>
                                <a href="{{route('reports.comprobante', $item->id)}}" title="Imprimir comprobante" target="_blank">
                                    <i class="fa fa-file-pdf"></i>
                                </a>
                            </td>
                            <td>
                                <a href="{{route('comprobante.edit', $item)}}" title="Editar comprobante">
                                    <i class="fa fa-edit"></i>
                                </a>
                            </td>
                            {{--<td>
                                <a href="{{route('comprobante.changeState', $item)}}" title="Cambiar disponibilidad">
                                    @if ($item->Estado == 1)
                                        <i class="fa fa-check-square"></i>
                                    @else
                                        <i class="fa fa-square"></i>
                                    @endif
                                </a>
                            </td>--}}
                        </tr>
                        @php $cont++; @endphp
                    @endforeach
                </tbody>
            </table><br>
            <div class="d-flex justify-content-center">
                {!! $items->appends(request()->input())->links() !!}
            </div>
            @else
                <h4 class="text-gray">No se encontraron elementos</h4>
            @endif
        </div>
    </div>
  </div>
  <!-- /.box-body -->
</div>
@endsection

@section('css')
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css" />
    <style>
        .box {
            position: relative;
            border-radius: 3px;
            background: #ffffff;
            border-top: 3px solid #d2d6de;
            margin-bottom: 20px;
            width: 100%;
            box-shadow: 0 1px 1px rgba(0,0,0,0.1);
        }
        .td-center {
            text-align: center;
        }
    </style>
@stop

@section('js')
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    {{--<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>--}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-3-typeahead/4.0.2/bootstrap3-typeahead.min.js" ></script>
    <script src="../../js/funciones.js"></script>
@stop
