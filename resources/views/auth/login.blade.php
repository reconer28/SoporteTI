@extends('layouts.app')
@section('title', 'Iniciar sesión')
@section('content')
    <section class="card tarjeta-autenticacion mx-auto">
        <img class="mb-4" src="{{ asset('images/logo.svg') }}" alt="SoporteTI" width="58" height="58">
        <h1 class="h3 fw-bold">Bienvenido a SoporteTI</h1>
        <p class="text-secondary mb-4">Ingresa para gestionar tus solicitudes.</p>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label" for="correo">Correo electrónico</label>
                <input class="form-control @error('email') is-invalid @enderror" type="email" name="email" id="correo" value="{{ old('email') }}" required maxlength="255" autocomplete="email" autofocus @error('email') aria-describedby="errorCorreo" aria-invalid="true" @enderror>
                @error('email')
                    <div class="invalid-feedback" id="errorCorreo">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-4">
                <label class="form-label" for="contrasena">Contraseña</label>
                <input class="form-control @error('password') is-invalid @enderror" type="password" name="password" id="contrasena" required autocomplete="current-password">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button class="btn btn-primary w-100" type="submit">
                Iniciar sesión
                <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i>
            </button>
        </form>
        <p class="text-secondary text-center small mt-4 mb-0">
            ¿Aún no tienes cuenta?
            <a href="{{ route('register') }}">Regístrate</a>
        </p>
    </section>
@endsection
