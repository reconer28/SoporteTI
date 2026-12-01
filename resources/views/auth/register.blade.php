@extends('layouts.app')
@section('title', 'Crear cuenta')
@section('content')
    <section class="card tarjeta-autenticacion mx-auto">
        <img class="mb-4" src="{{ asset('images/logo.svg') }}" alt="SoporteTI" width="58" height="58">
        <h1 class="h3 fw-bold">Crea tu cuenta</h1>
        <p class="text-secondary mb-4">Un espacio para tus solicitudes de soporte.</p>
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label" for="nombre">Nombre</label>
                <input class="form-control" name="name" id="nombre" value="{{ old('name') }}" required maxlength="100" autocomplete="name" autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label" for="correo">Correo electrónico</label>
                <input class="form-control" type="email" name="email" id="correo" value="{{ old('email') }}" required maxlength="255" autocomplete="email">
            </div>
            <div class="mb-3">
                <label class="form-label" for="contrasena">Contraseña</label>
                <input class="form-control" type="password" name="password" id="contrasena" required minlength="8" autocomplete="new-password" aria-describedby="ayudaContrasena">
                <div class="form-text" id="ayudaContrasena">Usa al menos 8 caracteres y un máximo de 72 bytes; los caracteres especiales pueden ocupar más de un byte.</div>
            </div>
            <div class="mb-4">
                <label class="form-label" for="confirmacion">Confirmar contraseña</label>
                <input class="form-control" type="password" name="password_confirmation" id="confirmacion" required minlength="8" autocomplete="new-password">
            </div>
            <button class="btn btn-primary w-100" type="submit">
                <i class="bi bi-person-plus me-2" aria-hidden="true"></i>
                Crear cuenta
            </button>
        </form>
        <p class="text-secondary text-center small mt-4 mb-0">
            ¿Ya tienes cuenta?
            <a href="{{ route('login') }}">Inicia sesión</a>
        </p>
    </section>
@endsection
