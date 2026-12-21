@extends('adminlte::page')

@section('title', 'Actualizar Comprobante | Transportes Ocaña')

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
        <form action="{{route('comprobante.update', $item)}}" method="post">
            @csrf

            @method('put')

            <div class="card card-info">

                <div class="card-header">
                    <h3 class="card-title">Editar Comprobante</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <div class="row">
                                    <div class="offset-md-7"></div>
                                    <div class="col-md-1 mt-1">
                                        <label>N°</label>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" name="NumeroComprobante" class="form-control" value="{{$item->NumeroComprobante}}">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="TipoComprobante">Tipo de Comprobante</label>
                                        <select name="TipoComprobante" class="form-control select2" style="width: 100%;">
                                            <option value="0">Seleccione una opción</option>
                                            @if($item->TipoComprobante == 1)
                                                <option value="1" selected>INGRESO</option>
                                                <option value="2">EGRESO</option>
                                            @elseif($item->TipoComprobante == 2)
                                                <option value="1">INGRESO</option>
                                                <option value="2" selected>EGRESO</option>
                                            @else
                                                <option value="1">INGRESO</option>
                                                <option value="2">EGRESO</option>
                                            @endif
                                        </select>
                                        @error('TipoComprobante')
                                            <small style="color:#FF0000">*{{$message}}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="Fecha">Fecha</label>
                                        <div class="input-group date" id="reservationdatetime" data-target-input="nearest">
                                            <input type="text" name="Fecha" id="Fecha" class="form-control datetimepicker-input" data-target="#reservationdatetime" value="{{$item->Fecha}}" autocomplete="off">
                                            <div class="input-group-append actualizaFecha" data-target="#reservationdatetime" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>
                                        @error('Fecha')
                                            <small style="color:#FF0000">*{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-8">
                                        <label for="Monto">Monto</label>
                                        <input type="text" name="Monto" class="form-control" value="{{$item->Monto}}" autocomplete="off">
                                        @error('Monto')
                                            <small style="color:#FF0000">*{{$message}}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="IdMoneda">Moneda</label>
                                        <select name="IdMoneda" class="form-control select2" style="width: 100%;">
                                            <option value="0">Seleccione una opción</option>
                                            @foreach ($monedass as $moneda)
                                                @if($monedas['id'] == $moneda['id'])
                                                    <option value="{{ $monedas['id'] }}" selected>{{ $moneda['Moneda'] }}</option>
                                                @else
                                                    <option value="{{ $moneda['id'] }}">{{ $moneda['Moneda'] }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        @error('IdMoneda')
                                            <small style="color:#FF0000">*{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="RecicbiDe">Recibido de</label>
                                <input type="text" name="RecicbiDe" class="form-control" value="{{ !empty($item->RecicbiDe) ? $item->RecicbiDe : "" }}" autocomplete="off">
                                @error('RecicbiDe')
                                    <small style="color:#FF0000">*{{$message}}</small>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="PorConceptoDe">Por concepto de</label>
                                <input type="text" name="PorConceptoDe" class="form-control" value="{{ !empty($item->PorConceptoDe) ? $item->PorConceptoDe : "" }}" autocomplete="off">
                                @error('PorConceptoDe')
                                    <small style="color:#FF0000">*{{$message}}</small>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="TipoPago">Tipo de Pago</label>
                                <select name="TipoPago" class="form-control select2" style="width: 100%;">
                                    <option value="0">Seleccione una opción</option>
                                    @if($item->TipoPago == 1)
                                        <option value="1" selected>EFECTIVO</option>
                                        <option value="2">CHEQUE</option>
                                        <option value="3">TRANSACCION</option>
                                        <option value="4">DEPOSITO</option>
                                    @elseif($item->TipoPago == 2)
                                        <option value="1">EFECTIVO</option>
                                        <option value="2" selected>CHEQUE</option>
                                        <option value="3">TRANSACCION</option>
                                        <option value="4">DEPOSITO</option>
                                    @elseif($item->TipoPago == 3)
                                        <option value="1">EFECTIVO</option>
                                        <option value="2">CHEQUE</option>
                                        <option value="3" selected>TRANSACCION</option>
                                        <option value="4">DEPOSITO</option>
                                    @elseif($item->TipoPago == 4)
                                        <option value="1">EFECTIVO</option>
                                        <option value="2">CHEQUE</option>
                                        <option value="3">TRANSACCION</option>
                                        <option value="4" selected>DEPOSITO</option>
                                    @else
                                        <option value="1">EFECTIVO</option>
                                        <option value="2">CHEQUE</option>
                                        <option value="3">TRANSACCION</option>
                                        <option value="4">DEPOSITO</option>
                                    @endif
                                </select>
                                @error('TipoPago')
                                    <small style="color:#FF0000">*{{$message}}</small>
                                @enderror
                            </div>
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="NumeroBanco">Cheque N°</label>
                                        <input type="text" name="NumeroBanco" class="form-control" value="{{ !empty($item->NumeroBanco) ? $item->NumeroBanco : "" }}" autocomplete="off" disabled>
                                        @error('NumeroBanco')
                                            <small style="color:#FF0000">*{{$message}}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="NombreBanco">Banco</label>
                                        <input type="text" name="NombreBanco" class="form-control" value="{{ !empty($item->NombreBanco) ? $item->NombreBanco : "" }}" disabled>
                                        @error('NombreBanco')
                                            <small style="color:#FF0000">*{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>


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

    <div class="col-md-3">
        <div class="card card-info">
            <div class="card-header">
                <h3 class="card-title">Carga de archivo</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('comprobante.uploadpdf') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="idArchivo" value="{{!empty($archivo->id) ? $archivo->id : 0 }}">
                    <input type="hidden" name="IdComprobante" value="{{$item->id}}">

                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="exampleInputFile">Selección</label>
                                <div class="controls">
                                    <input id="fichero1" type="file" style="display:none" name="urlpdf">
                                    <div class="input-append">
                                        <input id="falso1" class="input-xlarge form-control" type="text" aria-describedby="fileHelp" disabled>
                                        <a class="btn btn-file"><i class="fa fa-folder-open-o"></i> Seleccionar</a>
                                    </div>
                                </div>
                                @error('urlpdf')
                                    <small style="color:#FF0000">*{{$message}}</small>
                                @enderror

                                @if(!empty($archivo->Nombre))
                                    @php
                                        $cadenaExplode = explode(".", $archivo->Nombre);
                                        $ultimoElemento = end($cadenaExplode);
                                        $iconoArchivo = "fa-image";
                                        if($ultimoElemento == "pdf" || $ultimoElemento == "PDF")
                                            $iconoArchivo = "fa-file-pdf";
                                    @endphp
                                    <a href="{{ asset("/pdf/comprobantes/".$archivo->Nombre) }}" target="_blank">
                                        <i class="fa {{$iconoArchivo}}"></i> Ver archivo
                                    </a>
                                @endif
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label>Descripcion</label>
                                <input type="text" name="Descripcion" class="form-control" value="{{!empty($archivo->Descripcion) ? $archivo->Descripcion : "" }}">
                                @error('Descripcion')
                                    <small style="color:#FF0000">*{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <button type="submit" class="btn btn-primary" style="width:100%; height:54px;"><i class="fa fa-upload"></i>&nbsp;&nbsp;&nbsp;&nbsp; Subir</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('css')
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css" />
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css" rel="stylesheet"/>
    <style>
        .custom-file-input ~ .custom-file-label::after {
            content: "Examinar";
        }

        input[type="file"] {
            display: none;
        }
        .custom-file-upload {
            border: 1px solid #ccc;
            display: inline-block;
            padding: 6px 12px;
            cursor: pointer;
        }
    </style>
@stop

@section('js')

    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="../../js/funciones.js"></script>

    <script>
        cambiaTipoPago();
        function cambiaTipoPago() {
            $("[name=TipoPago]").change(function() {
                if($("[name=TipoPago] option:selected").val() == 2) {
                    $("[name=NumeroBanco]").prop('disabled', false);
                    $("[name=NombreBanco]").prop('disabled', false);
                }
                else {
                    $("[name=NumeroBanco]").val("").prop('disabled', true);
                    $("[name=NombreBanco]").val("").prop('disabled', true);
                }
            });

            if($("[name=TipoPago] option:selected").val() == 2) {
                $("[name=NumeroBanco]").prop('disabled', false);
                $("[name=NombreBanco]").prop('disabled', false);
            }
        }
        cambiaTipoComprobante();
        function cambiaTipoComprobante() {
            $("[name=TipoComprobante]").change(function() {
                if($("[name=TipoComprobante] option:selected").val() == 2) {
                    $("[name=RecicbiDe]").val("CONGREGACION CRISTIANA BONDAD.");
                }
                else {
                    $("[name=RecicbiDe]").val("");
                }
            });
        }

        $('.btn-file').on('click', function(){
        $(this).parent().prev().click();
        });
        $('input[name=urlpdf]').on('change', function(e){
            $(this).next().find('input').val($(this).val());
        });
    </script>
@stop
