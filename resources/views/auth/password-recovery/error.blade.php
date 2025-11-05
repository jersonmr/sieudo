@extends('layouts.app')

@section('title', 'Error en la Recuperación')

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <div class="logo-container">
            <h2>Recuperación de Contraseña</h2>
            <p class="text-muted">Error en el proceso</p>
        </div>

        <div class="alert alert-danger">
            <h5 class="alert-heading">
                <i class="bi bi-exclamation-triangle"></i> Error
            </h5>
            <hr>
            <p class="mb-0">{{ $message }}</p>
        </div>

        <div class="d-grid gap-2">
            <a href="{{ $redirect }}" class="btn btn-primary btn-lg">Aceptar</a>
        </div>
    </div>
</div>
@endsection
