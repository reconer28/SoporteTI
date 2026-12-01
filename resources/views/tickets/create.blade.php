@extends('layouts.app')
@section('title', 'Nueva solicitud')
@section('content')
    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-seccion">MIS SOLICITUDES</span>
            <h1>Nueva solicitud</h1>
        </div>
        <a class="btn btn-light" href="{{ route('tickets.index') }}">Volver al listado</a>
    </div>
    <section class="card tarjeta-formulario">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('tickets.store') }}">
                @csrf
                @include('tickets._form')
                <div class="d-flex gap-2 mt-4">
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-check2 me-1" aria-hidden="true"></i>
                        Guardar solicitud
                    </button>
                    <a class="btn btn-light" href="{{ route('tickets.index') }}">Cancelar</a>
                </div>
            </form>
        </div>
    </section>
@endsection
