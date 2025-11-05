@extends('layouts.app')

@section('title', 'Cuenta Bloqueada')

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <div class="logo-container">
            <h2>Cuenta Bloqueada</h2>
            <p class="text-muted">Recuperación de contraseña bloqueada</p>
        </div>

        <div class="alert alert-danger">
            <h5 class="alert-heading">
                <i class="bi bi-lock"></i> Acceso Bloqueado
            </h5>
            <hr>
            <p>{{ $message }}</p>
            <hr>
            <p class="mb-0">
                <strong>¿Qué puedo hacer?</strong><br>
                Por favor, contacte al administrador del sistema para desbloquear su cuenta
                y restablecer su contraseña.
            </p>
        </div>

        <div class="d-grid gap-2">
            <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Volver al Inicio</a>
        </div>
    </div>
</div>
@endsection
