@extends('adminlte::page')

@section('title', 'Registro Usuario | Admin CCB')

@section('content')
    <div class="row">
        <div class="col-md-6">
            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger" role="alert">
                    {{ session('error') }}
                </div>
            @endif
            <form action="{{ route('usuario.updchgpsw') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card card-info">

                    <div class="card-header">
                        <h3 class="card-title">Cambiar contraseña</h3>
                    </div>

                    <div class="card-body">

                        <div class="row">
                            <div class="col-sm-12">

                                <div class="form-group">
                                    <label for="password">Password Actual</label>
                                    <input type="password" name="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Ingrese la contraseña actual" required>

                                    @error('password')
                                        <br>
                                        <small style="color:#FF0000">*{{ $message }}</small>
                                        <br>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="newpsw">Nuevo Password</label>
                                    <input type="password" name="newpsw"
                                        class="form-control @error('newpsw') is-invalid @enderror"
                                        placeholder="Ingrese la contraseña nueva" required>
                                    @error('newpsw')
                                        <br>
                                        <small style="color:#FF0000">*{{ $message }}</small>
                                        <br>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="repnewpsw">Repetir Password</label>
                                    <input type="password" name="repnewpsw" class="form-control"
                                        placeholder="Repetir contraseña nueva" required>
                                </div>

                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i>&nbsp;&nbsp;
                                        Guardar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        @endsection
