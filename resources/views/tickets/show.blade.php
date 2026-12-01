@extends('layouts.app')
@section('title', 'Detalle de solicitud')
@section('content')
    <section class="card tarjeta-formulario">
        <div class="card-body p-4">
            @include('tickets._detail')
            <div class="d-flex flex-wrap gap-2 mt-4">
                <a class="btn btn-primary" href="{{ route('tickets.edit', $solicitud) }}">
                    <i class="bi bi-pencil me-1" aria-hidden="true"></i>
                    Editar
                </a>
                <a class="btn btn-light" href="{{ route('tickets.index') }}">Volver</a>
                <form method="POST" action="{{ route('tickets.destroy', $solicitud) }}" class="confirmar-eliminacion ms-sm-auto">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline-danger" type="submit">
                        <i class="bi bi-trash me-1" aria-hidden="true"></i>
                        Eliminar
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection
