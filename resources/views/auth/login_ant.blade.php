@extends('dash.index', ['class' => 'off-canvas-sidebar', 'activePage' => 'login', 'title' => __('Admin CCB')])

@section('content')
    <div class="container" style="height: auto;">
        <div class="row align-items-center">
            <div class="mb-3 ml-auto mr-auto text-center col-md-9">
            </div>
            <div class="ml-auto mr-auto col-lg-5 col-md-6 col-sm-8">
                <form class="form" method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="card card-login card-hidden">
                        <div class="text-center card-header card-header-primary">
                            <h4 class="card-title"><strong>{{ __('Control de acceso') }}</strong></h4>

                        </div>
                        <div class="card-body">
                            <p class="text-center card-description">{{ __('Ingresa tu correo ') }}
                                {{ __(' y contraseña ') }} </p>
                            <div class="bmd-form-group{{ $errors->has('email') ? ' has-danger' : '' }}">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="material-icons">email</i>
                                        </span>
                                    </div>
                                    <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                                        placeholder="{{ __('Email...') }}" required>
                                </div>
                                @if ($errors->has('email'))
                                    <div id="email-error" class="pl-3 error text-danger" for="email"
                                        style="display: block;">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </div>
                                @endif
                            </div>
                            <div class="bmd-form-group{{ $errors->has('password') ? ' has-danger' : '' }} mt-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="material-icons">lock_outline</i>
                                        </span>
                                    </div>
                                    <input type="password" name="password" id="password" class="form-control"
                                        placeholder="{{ __('Contraseña...') }}"
                                        value="{{ !$errors->has('password') ? 'secret' : '' }}" required>
                                </div>
                                @if ($errors->has('password'))
                                    <div id="password-error" class="pl-3 error text-danger" for="password"
                                        style="display: block;">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </div>
                                @endif
                            </div>
                            <div class="mt-3 ml-3 mr-auto form-check">
                                <label class="form-check-label">
                                    <input class="form-check-input" type="checkbox" name="remember"
                                        {{ old('remember') ? 'checked' : '' }}> {{ __('Recordarme') }}
                                    <span class="form-check-sign">
                                        <span class="check"></span>
                                    </span>
                                </label>
                            </div>
                        </div>
                        <div class="card-footer justify-content-center">
                            <button type="submit" class="btn btn-primary btn-link btn-lg">{{ __('Acceder') }}</button>
                        </div>
                    </div>
                </form>
                <div class="row">
                    <div class="text-center col-12">
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-light">
                                <small>{{ __('Olvidaste tu contraseña?') }}</small>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
