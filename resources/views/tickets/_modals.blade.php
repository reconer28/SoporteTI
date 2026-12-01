<div class="modal fade" id="modalSolicitud" tabindex="-1" aria-labelledby="tituloModalSolicitud" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <form id="formularioSolicitud" method="POST" action="{{ route('tickets.store') }}">
                @csrf
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="tituloModalSolicitud">Nueva solicitud</h2>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger d-none errores-formulario" role="alert"></div>
                    @include('tickets._form', ['prefijo' => 'modal'])
                </div>
                <div class="modal-footer">
                    <button class="btn btn-light" type="button" data-bs-dismiss="modal">Cancelar</button>
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-check2 me-1" aria-hidden="true"></i>
                        Guardar solicitud
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="modalDetalle" tabindex="-1" aria-labelledby="tituloModalDetalle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="tituloModalDetalle">Detalle de solicitud</h2>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <span class="text-secondary small" id="detalleNumero"></span>
                <h3 class="h4 mt-2" id="detalleTitulo"></h3>
                <p class="descripcion-solicitud mt-3" id="detalleDescripcion"></p>
                <dl class="row ficha-solicitud">
                    <dt class="col-sm-4">Categoría</dt>
                    <dd class="col-sm-8" id="detalleCategoria"></dd>
                    <dt class="col-sm-4">Prioridad</dt>
                    <dd class="col-sm-8" id="detallePrioridad"></dd>
                    <dt class="col-sm-4">Estado</dt>
                    <dd class="col-sm-8" id="detalleEstado"></dd>
                    <dt class="col-sm-4">Fecha de registro</dt>
                    <dd class="col-sm-8" id="detalleCreacion"></dd>
                    <dt class="col-sm-4">Última actualización</dt>
                    <dd class="col-sm-8" id="detalleActualizacion"></dd>
                </dl>
                <div id="detallePropietario" class="p-3 bg-light rounded-3 d-none">
                    <strong>Solicitante</strong>
                    <p class="mb-0 mt-1" id="detalleUsuario"></p>
                    <p class="text-secondary small mb-0" id="detalleCorreo"></p>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>
@if ($administracion ?? false)
    <div class="modal fade" id="modalEstado" tabindex="-1" aria-labelledby="tituloModalEstado" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="formularioEstado" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h2 class="modal-title fs-5" id="tituloModalEstado">Actualizar estado</h2>
                        <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-secondary" id="estadoTitulo"></p>
                        <div class="alert alert-danger d-none errores-formulario" role="alert"></div>
                        <label class="form-label" for="estadoSolicitud">Estado</label>
                        <select class="form-select" name="status" id="estadoSolicitud">
                            @foreach (\App\Models\SupportTicket::STATUSES as $opcion)
                                <option value="{{ $opcion }}">{{ ucfirst($opcion) }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback" data-error="status" id="estado-error-status"></div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-light" type="button" data-bs-dismiss="modal">Cancelar</button>
                        <button class="btn btn-primary" type="submit">Actualizar estado</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif
