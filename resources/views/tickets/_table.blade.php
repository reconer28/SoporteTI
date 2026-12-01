<section class="card tarjeta-tabla" id="panelSolicitudes"
    data-administracion="{{ ($administracion ?? false) ? '1' : '0' }}"
    data-listado="{{ ($administracion ?? false) ? route('admin.tickets.datos') : route('tickets.index') }}"
    data-base="{{ ($administracion ?? false) ? url('/admin/tickets') : url('/tickets') }}"
    data-crear="{{ route('tickets.store') }}">
    <div class="card-body">
        <div class="d-flex align-items-center justify-content-between gap-3 mb-3">
            <h2 class="h6 mb-0 fw-bold">{{ ($administracion ?? false) ? 'Solicitudes registradas' : 'Historial de solicitudes' }}</h2>
            <span class="small text-secondary" id="estadoActualizacion" role="status" aria-live="polite"></span>
        </div>
        <div class="alert alert-warning d-none" id="avisoConexion" role="status">No se pudo actualizar el listado. Se conservan los datos visibles.</div>
        <div class="table-responsive">
            <table class="table table-hover align-middle w-100" id="tablaSolicitudes">
                <caption class="visually-hidden">{{ ($administracion ?? false) ? 'Solicitudes de todos los usuarios' : 'Solicitudes del usuario actual' }}</caption>
                <thead>
                    <tr>
                        <th scope="col">N.º</th>
                        <th scope="col">Solicitud</th>
                        @if ($administracion ?? false)
                            <th scope="col">Solicitante</th>
                        @endif
                        <th scope="col">Categoría</th>
                        <th scope="col">Prioridad</th>
                        <th scope="col">Estado</th>
                        <th scope="col">Actualizada</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
        <noscript>
            <div class="alert alert-info">
                Activa JavaScript para utilizar la tabla y los modales.
                <a href="{{ route('tickets.create') }}">Registrar una solicitud</a>
            </div>
        </noscript>
    </div>
</section>
<script type="application/json" id="solicitudesIniciales">@json($solicitudes)</script>
@include('tickets._modals')
