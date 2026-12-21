@extends('adminlte::page')

@section('title', 'Usuarios | Transportes Ocaña')

@section('content_header')
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Roles
        <small>Listado</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="{{route('roles.index')}}"><i class="fa fa-home"></i>&nbsp; Principal</a></li>
        <li class="active ml-2"><a href="{{ route('roles.create') }}">Crear nuevo</a></li>
      </ol>
    </section>
@stop

@section('content')
<div class="card card-info">
  <div class="card-header">
      <h3 class="card-title">Roles</h3>
  </div>
  <div class="card-body">
    <div class="row mb-3">
      <div class="offset-md-9 col-md-3">
          <form action="{{ route('roles.index') }}" method="get">
              <div class="input-group margin">
                  <input type="text" name="rol" class="form-control" placeholder="Buscar por nombre..." value="{{$buscado}}">
                      <span class="input-group-btn">
                      <button type="submit" class="btn btn-info btn-flat"><i class="fa fa-search"></i></button>
                  </span>
              </div>
          </form>
      </div>
  </div>

  <div class="row">
      <div class="col-md-12">
          @if($roles->count()>0)
          <table class="table table-striped table-borderer text-center">
              <thead>
                  <tr>
                      <th>Nº</th>
                      <th>Nombre</th>
                      <th>Creado por</th>
                      <th>Creado en</th>
                      <th>Modificado</th>
                      <th colspan="2"></th>  
                  </tr>
              </thead>
              <tbody>
                  @php $cont=1; @endphp
                  @foreach ($roles as $item)
                      <tr>
                          <td>{{ $cont }}</td>
                          <td>{{ $item->nombre }}</td>
                          <td>{{ $item->usuario }}</td>
                          <td>{{ $item->created_at }}</td>
                          <td>{{ $item->updated_at }}</td>
                          <td>
                            <a href="{{route('roles.modulos_asignados', $item)}}" title="Asignar Módulos">
                                <i class="fa fa-tasks"></i>
                            </a>
                          </td>
                          <td>
                            <a href="{{route('roles.edit', $item)}}" title="Editar rol">
                                <i class="fa fa-edit"></i>
                            </a>
                          </td>
                      </tr>
                      @php $cont++; @endphp
                  @endforeach
              </tbody>
          </table><br>
          <div class="d-flex justify-content-center">
            {!! $roles->links() !!}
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

