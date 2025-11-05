@extends('layouts.app')

@section('title', 'Recuperación de Contraseña')

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <div class="logo-container">
            <h2>Recuperación de Contraseña</h2>
            <p class="text-muted">Ingrese su Cédula de Identidad</p>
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

        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i>
            Para recuperar su contraseña, ingrese su número de Cédula de Identidad y complete el captcha de verificación.
        </div>

        <form method="POST" action="{{ route('password.recovery.verify-cedula') }}">
            @csrf

            <div class="mb-3">
                <label for="cedula" class="form-label">Cédula de Identidad</label>
                <input type="text" class="form-control @error('cedula') is-invalid @enderror"
                       id="cedula" name="cedula" value="{{ old('cedula') }}" required autofocus
                       placeholder="Ej: 12345678">
                @error('cedula')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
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
                <button type="submit" class="btn btn-primary btn-lg">Continuar</button>
            </div>

            <div class="mt-3 text-center">
                <a href="{{ route('login') }}" class="text-decoration-none">
                    <i class="bi bi-arrow-left"></i> Volver al inicio de sesión
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
