@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Panel de Control</h4>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
                        </button>
                    </form>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <h5>¡Bienvenido, {{ Auth::user()->name }}!</h5>
                    <hr>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="card bg-primary text-white mb-3">
                                <div class="card-body">
                                    <h6 class="card-title">Información de Usuario</h6>
                                    <p class="mb-1"><strong>Nombre:</strong> {{ Auth::user()->name }}</p>
                                    <p class="mb-1"><strong>Cédula:</strong> {{ Auth::user()->cedula }}</p>
                                    <p class="mb-0"><strong>Email:</strong> {{ Auth::user()->email }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card bg-info text-white mb-3">
                                <div class="card-body">
                                    <h6 class="card-title">Estado de Cuenta</h6>
                                    <p class="mb-1"><strong>Preguntas de Seguridad:</strong> Configuradas</p>
                                    <p class="mb-0"><strong>Intentos de Recuperación:</strong> {{ Auth::user()->intento_recuperar }}/5</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <h6>Sistema de Egresados</h6>
                        <p class="mb-0">
                            Ha iniciado sesión exitosamente. Este es su panel de control donde podrá
                            gestionar su información y acceder a las funcionalidades del sistema.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
