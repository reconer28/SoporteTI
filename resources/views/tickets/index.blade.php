@extends('layouts.app')
@section('title', 'Mis solicitudes')
@section('content')
    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-seccion">MI ESPACIO</span>
            <h1>Mis solicitudes</h1>
            <p class="text-secondary mb-0">Registra un problema y consulta el avance de su atención.</p>
        </div>
        <button class="btn btn-primary" type="button" id="nuevaSolicitud">
            <i class="bi bi-plus-lg me-2" aria-hidden="true"></i>
            Nueva solicitud
        </button>
    </div>
    @include('tickets._table', ['administracion' => false])
@endsection
