@extends('adminlte::page')

@section('title', 'Activos fijos | Admin ccb')

@section('content_header')
    <section class="content-header">
        <h1>
            Activos fijos
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('mafactf.index') }}"><i class="fa fa-home"></i>&nbsp; Principal</a></li>
            <li class="ml-2 active"><a href="{{ route('mafactf.create') }}">Crear nuevo</a></li>
        </ol>
    </section>
@stop

@section('content')

    <form action="{{ route('mafactf.update', $mafactf->id) }}" method="post">
        @csrf

        @method('put')
        <input type="hidden" name="id" value="{{ $mafactf->id }}">
        <div class="row">
            <div class="col-md-6">
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title">Aspectos generales del activo fijo</h3>
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="Agencia">Codigo A. F.</label>
                                    <input type="text" name="mafActFId" class="form-control"
                                        value="{{ old('mafActFId', $mafactf->mafActFId) }}">
                                    @error('mafActFId')
                                        <br>
                                        <small style="color:#FF0000">*{{ $message }}</small>
                                        <br>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="Contacto">Local</label>
                                    <input type="text" name="mafActFLoc" class="form-control"
                                        value="{{ old('mafActFLoc', $mafactf->mafActFLoc) }}">
                                    @error('mafActFLoc')
                                        <br>
                                        <small style="color:#FF0000">*{{ $message }}</small>
                                        <br>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="Telefono">Area</label>
                                    <input type="text" name="mafActFIdArea" class="form-control"
                                        value="{{ old('mafActFIdArea', $mafactf->mafActFIdArea) }}">
                                    @error('mafActFIdArea')
                                        <br>
                                        <small style="color:#FF0000">*{{ $message }}</small>
                                        <br>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="Telefono">Tipo activo fijo</label>
                                    <input type="text" name="mafActFIdTAF" class="form-control"
                                        value="{{ old('mafActFIdTAF', $mafactf->mafActFIdTAF) }}">
                                    @error('mafActFIdTAF')
                                        <br>
                                        <small style="color:#FF0000">*{{ $message }}</small>
                                        <br>
                                    @enderror
                                </div>


                                <div class="form-group">
                                    <label for="Telefono">Fecha</label>
                                    <input type="text" name="mafActFFecha" class="form-control"
                                        value="{{ old('mafActFFecha', $mafactf->mafActFFecha) }}">
                                    @error('mafActFFecha')
                                        <br>
                                        <small style="color:#FF0000">*{{ $message }}</small>
                                        <br>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="Telefono">Piso</label>
                                    <input type="text" name="mafActFPiso" class="form-control"
                                        value="{{ old('mafActFPiso', $mafactf->mafActFPiso) }}">
                                    @error('mafActFObser')
                                        <br>
                                        <small style="color:#FF0000">*{{ $message }}</small>
                                        <br>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="Telefono">Estado</label>
                                    <input type="text" name="mafActFEstado" class="form-control"
                                        value="{{ old('mafActFEstado', $mafactf->mafActFEstado) }}">
                                    @error('mafActFEstado')
                                        <br>
                                        <small style="color:#FF0000">*{{ $message }}</small>
                                        <br>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="Telefono">Baja</label>
                                    <input type="text" name="mafActFBaja" class="form-control"
                                        value="{{ old('mafActFBaja', $mafactf->mafActFBaja) }}">
                                    @error('mafActFBaja')
                                        <br>
                                        <small style="color:#FF0000">*{{ $message }}</small>
                                        <br>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title">Valor economico activo fijo</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-12">

                                <div class="form-group">
                                    {{-- <label for="Telefono">Usuario</label> --}}
                                    <input type="hidden" name="mafActFUsr" class="form-control"
                                        value="{{ old('mafActFUsr', $mafactf->mafActFUsr) }}">

                                </div>

                                <div class="form-group">
                                    <label for="Telefono">Moneda</label>
                                    <input type="text" name="mafActFMon" class="form-control"
                                        value="{{ old('mafActFMon', $mafactf->mafActFMon) }}">
                                    @error('mafActFMon')
                                        <br>
                                        <small style="color:#FF0000">*{{ $message }}</small>
                                        <br>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="Telefono">Tipo de cambio</label>
                                    <input type="text" name="mafActFTCam" class="form-control"
                                        value="{{ old('mafActFTCam', $mafactf->mafActFTCam) }}">
                                    @error('mafActFTCam')
                                        <br>
                                        <small style="color:#FF0000">*{{ $message }}</small>
                                        <br>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="Telefono">Valor de compra</label>
                                    <input type="text" name="mafActFVComp" class="form-control"
                                        value="{{ old('mafActFVComp', $mafactf->mafActFVComp) }}">
                                    @error('mafActFVComp')
                                        <br>
                                        <small style="color:#FF0000">*{{ $message }}</small>
                                        <br>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="Telefono">Situacion actual del A.F.</label>
                                    <input type="text" name="mafActFSit" class="form-control"
                                        value="{{ old('mafActFSit', $mafactf->mafActFSit) }}">
                                    @error('mafActFSit')
                                        <br>
                                        <small style="color:#FF0000">*{{ $message }}</small>
                                        <br>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="Telefono">Proveedor</label>
                                    <input type="text" name="mafActFIdProv" class="form-control"
                                        value="{{ old('mafActFIdProv', $mafactf->mafActFIdProv) }}">
                                    @error('mafActFIdProv')
                                        <br>
                                        <small style="color:#FF0000">*{{ $message }}</small>
                                        <br>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="Telefono">Responsable</label>
                                    <input type="text" name="mafActFResp" class="form-control"
                                        value="{{ old('mafActFResp', $mafactf->mafActFResp) }}">
                                    @error('mafActFResp')
                                        <br>
                                        <small style="color:#FF0000">*{{ $message }}</small>
                                        <br>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="Telefono">Detalle</label>
                                    <input type="text" name="mafActFDlle" class="form-control"
                                        value="{{ old('mafActFDlle', $mafactf->mafActFDlle) }}">
                                    @error('mafActFDlle')
                                        <br>
                                        <small style="color:#FF0000">*{{ $message }}</small>
                                        <br>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title">Descripcion del activo fijo</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-12">
                            <div class="form-group">
                                <label for="Telefono">Descripacion</label>
                                <input type="text" name="mafActFDesc" class="form-control"
                                    value="{{ old('mafActFDesc', $mafactf->mafActFDesc) }}">
                                @error('mafActFDesc')
                                    <br>
                                    <small style="color:#FF0000">*{{ $message }}</small>
                                    <br>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="Telefono">Color</label>
                                <input type="text" name="mafActFColor" class="form-control"
                                    value="{{ old('mafActFColor', $mafactf->mafActFColor) }}">
                                @error('mafActFColor')
                                    <br>
                                    <small style="color:#FF0000">*{{ $message }}</small>
                                    <br>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="Telefono">Cantidad</label>
                                <input type="text" name="mafActFCant" class="form-control"
                                    value="{{ old('mafActFCant', $mafactf->mafActFCant) }}">
                                @error('mafActFCant')
                                    <br>
                                    <small style="color:#FF0000">*{{ $message }}</small>
                                    <br>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="Telefono">Observaciones</label>
                                <input type="text" name="mafActFObser" class="form-control"
                                    value="{{ old('mafActFObser', $mafactf->mafActFObser) }}">
                                @error('mafActFObser')
                                    <br>
                                    <small style="color:#FF0000">*{{ $message }}</small>
                                    <br>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="Telefono">Marca</label>
                                <input type="text" name="mafActFMarca" class="form-control"
                                    value="{{ old('mafActFMarca', $mafactf->mafActFMarca) }}">
                                @error('mafActFMarca')
                                    <br>
                                    <small style="color:#FF0000">*{{ $message }}</small>
                                    <br>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="Telefono">Modelo</label>
                                <input type="text" name="mafActFModelo" class="form-control"
                                    value="{{ old('mafActFModelo', $mafactf->mafActFModelo) }}">
                                @error('mafActFModelo')
                                    <br>
                                    <small style="color:#FF0000">*{{ $message }}</small>
                                    <br>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="Telefono">Serie</label>
                                <input type="text" name="mafActFSerie" class="form-control"
                                    value="{{ old('mafActFSerie', $mafactf->mafActFSerie) }}">
                                @error('mafActFSerie')
                                    <br>
                                    <small style="color:#FF0000">*{{ $message }}</small>
                                    <br>
                                @enderror
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title">Ajustes monetarios del activo fijo</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-12">

                                <div class="form-group">
                                    <label for="Telefono">Valor activo fijo acumulado</label>
                                    <input type="text" name="mafActFValAjAcu" class="form-control"
                                        value="{{ old('mafActFValAjAcu', $mafactf->mafActFValAjAcu) }}">
                                    @error('mafActFValAjAcu')
                                        <br>
                                        <small style="color:#FF0000">*{{ $message }}</small>
                                        <br>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="Telefono">Depresacion acumulada</label>
                                    <input type="text" name="mafActFDeprAcum" class="form-control"
                                        value="{{ old('mafActFDeprAcum', $mafactf->mafActFDeprAcum) }}">
                                    @error('mafActFDeprAcum')
                                        <br>
                                        <small style="color:#FF0000">*{{ $message }}</small>
                                        <br>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="Telefono">Vida util A. F.</label>
                                    <input type="text" name="mafActFVUtil" class="form-control"
                                        value="{{ old('mafActFVUtil', $mafactf->mafActFVUtil) }}">
                                    @error('mafActFVUtil')
                                        <br>
                                        <small style="color:#FF0000">*{{ $message }}</small>
                                        <br>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="Telefono">Numero cuenta</label>
                                    <input type="text" name="mafActFNroCta" class="form-control"
                                        value="{{ old('mafActFNroCta', $mafactf->mafActFNroCta) }}">
                                    @error('mafActFNroCta')
                                        <br>
                                        <small style="color:#FF0000">*{{ $message }}</small>
                                        <br>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="Telefono">Numero de ajuste</label>
                                    <input type="text" name="mafActFNoAjus" class="form-control"
                                        value="{{ old('mafActFNoAjus', $mafactf->mafActFNoAjus) }}">
                                    @error('mafActFNoAjus')
                                        <br>
                                        <small style="color:#FF0000">*{{ $message }}</small>
                                        <br>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i>&nbsp;&nbsp;
                                        Actualizar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

@endsection
