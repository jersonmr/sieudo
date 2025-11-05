@extends('layouts.app')

@section('title', 'Iniciar Sesión')

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <div class="logo-container">
            <h2>Sistema de Egresados</h2>
            <p class="text-muted">Iniciar Sesión</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label for="cedula" class="form-label">Cédula de Identidad</label>
                <input type="text" class="form-control @error('cedula') is-invalid @enderror"
                       id="cedula" name="cedula" value="{{ old('cedula') }}" required autofocus>
                @error('cedula')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Contraseña</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror"
                       id="password" name="password" required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">
                        Recordarme
                    </label>
                </div>
            </div>

            <div class="mb-3">
                <div class="g-recaptcha" data-sitekey="{{ config('recaptcha.site_key') }}"></div>
                @error('g-recaptcha-response')
                    <div class="text-danger mt-2">{{ $message }}</div>
                @enderror
                @error('recaptcha')
                    <div class="text-danger mt-2">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-lg">Iniciar Sesión</button>
            </div>

            <div class="mt-3 text-center">
                <a href="{{ route('password.recovery.cedula') }}" class="text-decoration-none">
                    ¿Olvidó su contraseña?
                </a>
            </div>

            <div class="mt-2 text-center">
                <span class="text-muted">¿No tiene una cuenta?</span>
                <a href="{{ route('register') }}" class="text-decoration-none">Registrarse</a>
            </div>
        </form>
    </div>
</div>
@endsection
