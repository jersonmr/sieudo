@extends('layouts.app')

@section('title', 'Nueva Contraseña')

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <div class="logo-container">
            <h2>Nueva Contraseña</h2>
            <p class="text-muted">Establezca su nueva contraseña</p>
        </div>

        <div class="alert alert-success">
            <i class="bi bi-check-circle"></i>
            Sus respuestas de seguridad son correctas. Ahora puede establecer una nueva contraseña.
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

        <form method="POST" action="{{ route('password.recovery.update') }}">
            @csrf

            <div class="mb-3">
                <label for="password" class="form-label">Nueva Contraseña</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror"
                       id="password" name="password" required autofocus
                       placeholder="Mínimo 8 caracteres">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text">
                    La contraseña debe tener al menos 8 caracteres.
                </div>
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirmar Nueva Contraseña</label>
                <input type="password" class="form-control"
                       id="password_confirmation" name="password_confirmation" required
                       placeholder="Repita la contraseña">
            </div>

            <div class="alert alert-warning">
                <small>
                    <strong>Importante:</strong> Una vez establecida la nueva contraseña, el contador de intentos se reiniciará.
                </small>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-lg">Actualizar Contraseña</button>
            </div>
        </form>
    </div>
</div>
@endsection
