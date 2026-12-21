@extends('adminlte::page')

@section('title', 'Personal | Transportes Ocaña')

@section('content_header')    
    <section class="content-header">
      <h1>
        Personal
        <small>Listado</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="{{route('persona.index')}}"><i class="fa fa-home"></i>&nbsp; Principal</a></li>
        <li class="active ml-2"><a href="{{ route('persona.create') }}">Crear nuevo</a></li>
      </ol>
    </section>
@stop

@section('content')
<div class="card card-info">
  <div class="card-header">
      <h3 class="card-title">Lista del Personal</h3>
  </div>
  <div class="card-body">
    <div class="row mb-3">
      <div class="offset-md-9 col-md-3">
          <form action="{{ route('persona.index') }}" method="get">
              <div class="input-group margin">
                  <input type="text" name="personal" class="form-control" placeholder="Buscar personal..." value="{{$buscado}}">
                      <span class="input-group-btn">
                      <button type="submit" class="btn btn-info btn-flat"><i class="fa fa-search"></i></button>
                  </span>
              </div>
          </form>
      </div>
    </div>

    <div class="row">
      <div class="col-md-12">
        @if($personas->count()>0)
        <table class="table table-striped table-borderer text-center">
            <thead>
                <tr>
                    <th>Nº</th>                  
                    <th>Nombres</th>
                    <th>Apellido Paterno</th>
                    <th>Apellido Materno</th>
                    <th>Cargo</th>
                    <th>Documento de Identidad</th>                  
                    <th>Creado por</th>
                    <th>Creado</th>
                    <th colspan="2"></th>  
                </tr>
            </thead>
            <tbody>
                @php $cont=1; @endphp
                @foreach ($personas as $persona)
                    <tr>                    
                        <td>{{ $cont }}</td>
                        <td>{{ $persona->Nombres}}</td>
                        <td>{{ $persona->ApPaterno}}</td>
                        <td>{{ $persona->ApMaterno}}</td>
                        <td>{{ $persona->Cargo}}</td>
                        <td>{{ $persona->DocumentoIdentidad}}</td>                      
                        <td>{{ $persona->usuario }}</td>
                        <td>{{ $persona->creado }}</td>
                        <td>
                          <a href="{{route('persona.show', $persona)}}" title="Ver detalles">
                              <i class="fa fa-eye"></i>
                          </a>
                        </td>
                        <td>
                          <a href="{{route('persona.edit', $persona)}}" title="Editar persona">
                              <i class="fa fa-edit"></i>
                          </a>
                        </td>
                        <td>
                          <a href="{{route('persona.changeState', $persona)}}" title="Cambiar disponibilidad">
                              @if ($persona->Estado == 1)
                                  <i class="fa fa-check-square"></i>
                              @else
                                  <i class="fa fa-square"></i>
                              @endif
                          </a>
                        </td>
                    </tr>
                    @php $cont++; @endphp
                @endforeach
            </tbody>
        </table><br>
        <div class="d-flex justify-content-center">
          {!! $personas->links() !!}
        </div>
        @else
          <h4 class="text-gray">No se encontraron elementos</h4>
        @endif
      </div>
    </div>

  </div>
  <!-- /.box-body -->
</div>        
@stop

