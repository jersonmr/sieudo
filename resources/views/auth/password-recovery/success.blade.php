@extends('layouts.app')

@section('title', 'Contraseña Actualizada')

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <div class="logo-container">
            <h2>Contraseña Actualizada</h2>
            <p class="text-muted">Proceso completado exitosamente</p>
        </div>

        <div class="alert alert-success">
            <h5 class="alert-heading">
                <i class="bi bi-check-circle"></i> ¡Éxito!
            </h5>
            <hr>
            <p class="mb-0">{{ $message }}</p>
        </div>

        <div class="card bg-light mb-3">
            <div class="card-body">
                <h6 class="card-title">Próximos pasos:</h6>
                <ul class="mb-0">
                    <li>Inicie sesión con su nueva contraseña</li>
                    <li>Asegúrese de recordar su nueva contraseña</li>
                    <li>Por seguridad, no comparta su contraseña con nadie</li>
                </ul>
            </div>
        </div>

        <div class="d-grid gap-2">
            <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Ir a Iniciar Sesión</a>
        </div>
    </div>
</div>
@endsection
