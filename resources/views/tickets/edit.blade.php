@extends('layouts.app')
@section('title', 'Editar solicitud')
@section('content')
    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-seccion">SOLICITUD #{{ $solicitud->id }}</span>
            <h1>Editar solicitud</h1>
        </div>
        <a class="btn btn-light" href="{{ route('tickets.index') }}">Volver al listado</a>
    </div>
    <section class="card tarjeta-formulario">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('tickets.update', $solicitud) }}">
                @csrf
                @method('PUT')
                @include('tickets._form')
                <div class="d-flex gap-2 mt-4">
                    <button class="btn btn-primary" type="submit">Guardar cambios</button>
                    <a class="btn btn-light" href="{{ route('tickets.index') }}">Cancelar</a>
                </div>
            </form>
        </div>
    </section>
@endsection
