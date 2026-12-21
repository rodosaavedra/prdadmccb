@extends('adminlte::page')

@section('title', 'ADMIN')

@section('content_header')
    <h1>Listado de cumpleañeros</h1>
@stop

@section('content')

    <table id="mdmie" class="table table-striped table-bordered shadow-lg mt-4" style="width:100%">
        <thead class="bg-primary text-white">
            <tr>
                <th scope="col">Codigo</th>
                <th scope="col">Nombre</th>
                <th scope="col">Dia de cumpleaños</th>

            </tr>
        </thead>
        <tbody>
            @foreach ($cumples as $mdmie)
                <tr>
                    <td>{{ $mdmie->mdMieCmie }}</td>
                    <td>{{ $mdmie->mdMieNmie }}</td>
                    <td>{{ $mdmie->dia }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
    <link href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap5.min.css" rel="stylesheet">
@stop

@section('js')
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#mdmie').DataTable({
                "lengthMenu": [
                    [5, 10, 50, -1],
                    [5, 10, 50, "All"]
                ]
            });
        });
    </script>

@stop
