@extends('layouts.app')

@section('title', 'Registro de Egresado')

@section('content')
<div class="auth-container">
    <div class="auth-card" style="max-width: 600px;">
        <div class="logo-container">
            <h2>Sistema de Egresados</h2>
            <p class="text-muted">Registro de Nuevo Egresado</p>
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

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Nombre Completo</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror"
                       id="name" name="name" value="{{ old('name') }}" required autofocus>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="cedula" class="form-label">Cédula de Identidad</label>
                <input type="text" class="form-control @error('cedula') is-invalid @enderror"
                       id="cedula" name="cedula" value="{{ old('cedula') }}" required>
                @error('cedula')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Correo Electrónico</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror"
                       id="email" name="email" value="{{ old('email') }}" required>
                @error('email')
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
                <label for="password_confirmation" class="form-label">Confirmar Contraseña</label>
                <input type="password" class="form-control" id="password_confirmation"
                       name="password_confirmation" required>
            </div>

            <hr class="my-4">

            <h5 class="mb-3">Preguntas de Seguridad</h5>
            <p class="text-muted small">Seleccione y responda dos preguntas de seguridad. Estas preguntas se utilizarán para recuperar su contraseña en caso de olvido.</p>

            <div class="mb-3">
                <label for="pregunta_1" class="form-label">Primera Pregunta</label>
                <select class="form-select @error('pregunta_1') is-invalid @enderror"
                        id="pregunta_1" name="pregunta_1" required>
                    <option value="">Seleccione una pregunta...</option>
                    @foreach($preguntas as $pregunta)
                        <option value="{{ $pregunta->id }}" {{ old('pregunta_1') == $pregunta->id ? 'selected' : '' }}>
                            {{ $pregunta->pregunta }}
                        </option>
                    @endforeach
                </select>
                @error('pregunta_1')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="respuesta_1" class="form-label">Respuesta a la Primera Pregunta</label>
                <input type="text" class="form-control @error('respuesta_1') is-invalid @enderror"
                       id="respuesta_1" name="respuesta_1" value="{{ old('respuesta_1') }}" required>
                @error('respuesta_1')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="pregunta_2" class="form-label">Segunda Pregunta</label>
                <select class="form-select @error('pregunta_2') is-invalid @enderror"
                        id="pregunta_2" name="pregunta_2" required>
                    <option value="">Seleccione una pregunta...</option>
                    @foreach($preguntas as $pregunta)
                        <option value="{{ $pregunta->id }}" {{ old('pregunta_2') == $pregunta->id ? 'selected' : '' }}>
                            {{ $pregunta->pregunta }}
                        </option>
                    @endforeach
                </select>
                @error('pregunta_2')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="respuesta_2" class="form-label">Respuesta a la Segunda Pregunta</label>
                <input type="text" class="form-control @error('respuesta_2') is-invalid @enderror"
                       id="respuesta_2" name="respuesta_2" value="{{ old('respuesta_2') }}" required>
                @error('respuesta_2')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-lg">Registrarse</button>
            </div>

            <div class="mt-3 text-center">
                <span class="text-muted">¿Ya tiene una cuenta?</span>
                <a href="{{ route('login') }}" class="text-decoration-none">Iniciar Sesión</a>
            </div>
        </form>
    </div>
</div>
@endsection
