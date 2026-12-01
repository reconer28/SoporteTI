@extends('layouts.app')
@section('title', 'Administración')
@section('content')
    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-seccion">MESA DE AYUDA</span>
            <h1>Panel administrativo</h1>
            <p class="text-secondary mb-0">Supervisa las solicitudes y actualiza su atención.</p>
        </div>
        <span class="indicador-actualizacion">
            <span></span>
            Actualización cada 5 segundos
        </span>
    </div>
    <div class="row g-3 mb-4">
        @foreach (['pendiente' => ['Pendientes', 'bi-hourglass-split', 'ambar'], 'en proceso' => ['En proceso', 'bi-arrow-repeat', 'azul'], 'resuelto' => ['Resueltas', 'bi-check2-circle', 'verde']] as $clave => [$nombre, $icono, $color])
            <div class="col-md-4">
                <section class="card tarjeta-estadistica">
                    <div>
                        <p class="text-secondary mb-1">{{ $nombre }}</p>
                        <strong data-contador="{{ $clave }}">{{ $totales[$clave] ?? 0 }}</strong>
                    </div>
                    <span class="icono-estadistica tono-{{ $color }}">
                        <i class="bi {{ $icono }}" aria-hidden="true"></i>
                    </span>
                </section>
            </div>
        @endforeach
    </div>
    <div class="card mb-4">
        <div class="card-body d-flex align-items-end flex-wrap gap-3">
            <div>
                <label class="form-label" for="filtroEstado">Filtrar por estado</label>
                <select class="form-select" id="filtroEstado">
                    <option value="">Todos los estados</option>
                    @foreach (\App\Models\SupportTicket::STATUSES as $opcion)
                        <option value="{{ $opcion }}" @selected(($estado ?? '') === $opcion)>{{ ucfirst($opcion) }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn btn-light" type="button" id="limpiarFiltros">
                <i class="bi bi-x-circle me-1" aria-hidden="true"></i>
                Limpiar filtros
            </button>
            <p class="text-secondary small mb-2 ms-md-auto">Los contadores muestran el total general.</p>
        </div>
    </div>
    @include('tickets._table', ['administracion' => true])
@endsection
