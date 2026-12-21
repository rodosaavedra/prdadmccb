@extends('adminlte::page')

@section('title', 'Personal | Transportes Ocaña')

@section('content_header')
    <section class="content-header">
      <h1>
        Tipo activo fijo
        <small>Listado</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="{{route('maftaf.index')}}"><i class="fa fa-home"></i>&nbsp; Principal</a></li>
        <li class="active ml-2"><a href="{{ route('maftaf.create') }}">Crear nuevo</a></li>
      </ol>
    </section>
@stop

@section('content')
<div class="card card-info">
  <div class="card-header">
      <h3 class="card-title">Lista de tipo de activos</h3>
  </div>
  <div class="card-body">
    <div class="row mb-3">
      <div class="offset-md-9 col-md-3">
          <form action="{{ route('maftaf.index') }}" method="get">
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
        @php
           // dd($maftafs);
        @endphp
        @if($maftafs->count()>0)
        {{-- <table class="table table-striped table-borderer text-center"> --}}
        <table id="mdper" class="table text-center table-striped table-bordered shadow-lg mt-4" style="width:100%">
            <thead class="bg-primary text-white">
                <tr>
                    <th>Nº</th>
                    <th>Nombres</th>
                    <th>Descripcion</th>
                    <th>Creado por</th>
                    <th>Creado</th>
                    <th colspan="3"></th>
                </tr>
            </thead>
            <tbody>
                @php $cont=1; @endphp
                @foreach ($maftafs as $maftaf)
                    <tr>
                        <td>{{ $cont }}</td>
                        <td>{{ $maftaf->Nombres}}</td>
                        <td>{{ $maftaf->Descrip}}</td>
                        <td>{{ $maftaf->usuario }}</td>
                        <td>{{ $maftaf->creado }}</td>
                        <td>
                           <a href="{{route('maftaf.show', ['maftaf' => $maftaf->id])}}" title="Ver detalles">
                              <i class="fa fa-eye"></i>
                          </a>
                        </td>
                        <td>
                          <a href="{{route('maftaf.edit', ['maftaf' => $maftaf->id])}}" title="Editar tipo activo fijo">
                              <i class="fa fa-edit"></i>
                          </a>
                        </td>
                        <td>
                          <a href="{{route('maftaf.changeState', ['maftaf' => $maftaf->id])}}" title="Cambiar disponibilidad">
                              @if ($maftaf->mafTAFBaja == 0)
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

        @else
          <h4 class="text-gray">No se encontraron elementos</h4>
        @endif
      </div>
    </div>

  </div>
  <!-- /.box-body -->
</div>
@stop


@section('css')
    {{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
    {{-- <link href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap5.min.css" rel="stylesheet"> --}}
    <!-- Estilos de DataTables (puedes cambiar la versión según tus necesidades) -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css">
@stop

@section('js')


<!-- Script de DataTables -->
<script type="text/javascript" src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>

{{--     <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap5.min.js"></script> --}}
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if (session('created') == 'ok')
        <script>
            Swal.fire(
                'Creado!',
                'Registro de membresia creado correctamente...!',
                'success'
            )
        </script>
    @endif
    @if (session('update') == 'ok')
        <script>
            Swal.fire({
                position: 'center',
                icon: 'success',
                title: 'Membresia actualizada, correctamente...!',
                showConfirmButton: false,
                timer: 1500
            })
        </script>
    @endif
    @if (session('deleted') == 'ok')
        <script>
            Swal.fire(
                'Eliminado!',
                'Registro de membresia eliminado permanentemente.',
                'success'
            )
        </script>
    @endif


    <script>


        $(document).ready(function() {
            $('#mdper').DataTable({
                "paging": true,
                "lengthMenu": [
                    [5, 10, 50, -1],
                    [5, 10, 50, "All"]
                ],
                responsive: true,
                autoWidth: false,
                "language": {
                    "lengthMenu": "Mostrar _MENU_ registros por pagina",
                    "zeroRecords": "No se ha encontrado - vacio",
                    "info": "Mostrando la pagina _PAGE_ de _PAGES_",
                    "infoEmpty": "No hay registros",
                    "infoFiltered": "(Filtrado de _MAX_ registros totales)",
                    'search': 'Buscar:',
                    'paginate': {
                        'next': 'Siguiente',
                        'previous': 'Anterior'
                    }
                }
            });
            $('.form-delete').submit(function(e) {
                e.preventDefault();

                Swal.fire({
                    title: '¿Quiere eliminar el registro?',
                    text: "Se eliminara permanentemente!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Si, Eliminar!',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Swal.fire(
                        //   'Deleted!',
                        //   'Your file has been deleted.',
                        //   'success'
                        // )

                        this.submit();
                    }
                })

            })
        });
    </script>

@stop

