@extends('layouts.app')
@section('title', 'Detalle administrativo')
@section('content')
    <section class="card tarjeta-formulario">
        <div class="card-body p-4">
            @include('tickets._detail')
            <div class="bg-light p-3 rounded-3 mb-4">
                <strong>Solicitante</strong>
                <p class="mb-0 mt-1">{{ $solicitud->user->name }}</p>
                <p class="text-secondary small mb-0">{{ $solicitud->user->email }}</p>
            </div>
            @include('admin._status')
            <a class="btn btn-light mt-4" href="{{ route('admin.tickets.index') }}">Volver al panel</a>
        </div>
    </section>
@endsection
