@extends('layouts.app')

@section('title', 'Preguntas de Seguridad')

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <div class="logo-container">
            <h2>Preguntas de Seguridad</h2>
            <p class="text-muted">Responda las preguntas para recuperar su contraseña</p>
        </div>

        @if($intentos > 0)
            <div class="alert alert-warning">
                <strong>Atención:</strong> Ha realizado {{ $intentos }} intento(s) fallido(s).
                Le quedan {{ 5 - $intentos }} intento(s) restante(s).
            </div>
        @endif

        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i>
            Por favor, responda las siguientes preguntas de seguridad que estableció durante su registro.
        </div>

        <form method="POST" action="{{ route('password.recovery.verify-questions') }}">
            @csrf

            @foreach($respuestas as $respuesta)
                <div class="mb-4">
                    <label for="respuesta_{{ $respuesta->id }}" class="form-label">
                        <strong>{{ $respuesta->pregunta->pregunta }}</strong>
                    </label>
                    <input type="text" class="form-control"
                           id="respuesta_{{ $respuesta->id }}"
                           name="respuesta_{{ $respuesta->id }}"
                           required
                           placeholder="Ingrese su respuesta">
                </div>
            @endforeach

            <div class="alert alert-secondary">
                <small>
                    <strong>Nota:</strong> Las respuestas no distinguen entre mayúsculas y minúsculas.
                    Asegúrese de ingresar sus respuestas exactamente como las registró.
                </small>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-lg">Verificar Respuestas</button>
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
