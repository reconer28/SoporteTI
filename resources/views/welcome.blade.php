@extends('layouts.app')
@section('title', 'Inicio')
@section('content')
    <section class="presentacion card border-0">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="etiqueta-seccion">COMUNIDAD EDUCATIVA</span>
                <h1 class="display-5 fw-bold mt-3">
                    Tu solicitud, atendida
                    <br>
                    con seguimiento.
                </h1>
                <p class="text-secondary fs-5 mt-3 mb-4">Reporta un problema técnico y consulta su avance en un solo lugar.</p>
                @auth
                    <a class="btn btn-primary" href="{{ route('tickets.index') }}">
                        <i class="bi bi-ticket-detailed me-2" aria-hidden="true"></i>
                        Mis solicitudes
                    </a>
                    @if (auth()->user()->role === 'admin')
                        <a class="btn btn-outline-primary ms-sm-2 mt-2 mt-sm-0" href="{{ route('admin.tickets.index') }}">Panel administrativo</a>
                    @endif
                @else
                    <a class="btn btn-primary" href="{{ route('login') }}">
                        Ingresar al sistema
                        <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i>
                    </a>
                    <a class="btn btn-outline-primary ms-sm-2 mt-2 mt-sm-0" href="{{ route('register') }}">Crear cuenta</a>
                @endauth
            </div>
            <div class="col-lg-4 d-none d-lg-flex justify-content-center">
                <div class="imagen-presentacion">
                    <img src="{{ asset('images/logo.svg') }}" alt="Soporte técnico" width="145" height="145">
                </div>
            </div>
        </div>
    </section>
    <div class="row g-4 mt-2">
        @foreach ([['bi-pc-display', 'Registra', 'Describe el problema, su categoría y prioridad.'], ['bi-clock-history', 'Consulta', 'Revisa el estado de tus solicitudes cuando lo necesites.'], ['bi-check2-circle', 'Da seguimiento', 'Mantén organizada la información de cada atención.']] as [$icono, $titulo, $descripcion])
            <div class="col-md-4">
                <section class="card tarjeta-paso h-100">
                    <div class="icono-paso">
                        <i class="bi {{ $icono }}" aria-hidden="true"></i>
                    </div>
                    <h2 class="h5 mt-3">{{ $titulo }}</h2>
                    <p class="text-secondary mb-0">{{ $descripcion }}</p>
                </section>
            </div>
        @endforeach
    </div>
@endsection
