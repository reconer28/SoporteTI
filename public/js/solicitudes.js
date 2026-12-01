'use strict';

document.addEventListener('DOMContentLoaded', function () {
    const avisoConexion = document.getElementById('avisoConexion');

    if (!window.jQuery || !window.bootstrap || !window.Swal) {
        if (avisoConexion) {
            avisoConexion.textContent = 'No se pudieron cargar los componentes de la interfaz. Revisa la conexión a Internet y recarga la página.';
            avisoConexion.classList.remove('d-none');
        }
        return;
    }

    const $ = window.jQuery;
    const token = document.querySelector('meta[name="csrf-token"]')?.content;
    const alertaExito = document.querySelector('.alerta-exito');

    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
        timeout: 12000
    });

    function mostrarExito(mensaje) {
        Swal.fire({
            icon: 'success',
            title: 'Operación realizada',
            text: mensaje,
            confirmButtonText: 'Aceptar',
            confirmButtonColor: '#2563EB'
        });
    }

    function mensajeError(respuesta) {
        if (respuesta.status === 401 || respuesta.status === 419) {
            return 'Tu sesión venció. Guarda la información que estás escribiendo e inicia sesión nuevamente.';
        }
        if (respuesta.status === 403) {
            return 'No tienes permiso para realizar esta operación.';
        }
        if (respuesta.status === 404) {
            return 'La solicitud ya no está disponible. Actualiza el listado.';
        }
        if (respuesta.status === 0) {
            return 'No se pudo conectar con el servidor. Revisa tu conexión e inténtalo nuevamente.';
        }
        return 'No se pudo completar la operación. Inténtalo nuevamente.';
    }

    function mostrarError(respuesta) {
        Swal.fire({ icon: 'error', title: 'No se pudo continuar', text: mensajeError(respuesta), confirmButtonText: 'Aceptar', confirmButtonColor: '#2563EB' });
    }

    if (alertaExito) {
        mostrarExito(alertaExito.dataset.mensaje);
    }

    document.querySelectorAll('.confirmar-eliminacion').forEach(function (formulario) {
        formulario.addEventListener('submit', function (evento) {
            evento.preventDefault();
            Swal.fire({
                icon: 'warning', title: '¿Eliminar esta solicitud?',
                text: 'Esta acción no se puede deshacer.', showCancelButton: true,
                confirmButtonText: 'Sí, eliminar', cancelButtonText: 'Cancelar',
                confirmButtonColor: '#b42336', cancelButtonColor: '#64748b'
            }).then(function (resultado) {
                if (resultado.isConfirmed) formulario.submit();
            });
        });
    });

    const panel = document.getElementById('panelSolicitudes');
    if (!panel) return;

    if (!$.fn.DataTable) {
        avisoConexion.textContent = 'No se pudo cargar la tabla. Revisa la conexión a Internet y recarga la página.';
        avisoConexion.classList.remove('d-none');
        return;
    }

    const administracion = panel.dataset.administracion === '1';
    const base = panel.dataset.base;
    const filtroEstado = document.getElementById('filtroEstado');
    const estadoActualizacion = document.getElementById('estadoActualizacion');
    const formularioSolicitud = document.getElementById('formularioSolicitud');
    const formularioEstado = document.getElementById('formularioEstado');
    const modalSolicitud = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalSolicitud'));
    const modalDetalle = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalDetalle'));
    const modalEstado = administracion ? bootstrap.Modal.getOrCreateInstance(document.getElementById('modalEstado')) : null;
    let solicitudEditada = null;
    let solicitudEstado = null;
    let peticionActual = null;
    let numeroPeticion = 0;
    let numeroDetalle = 0;
    let datosIniciales = [];

    try {
        datosIniciales = JSON.parse(document.getElementById('solicitudesIniciales').textContent);
    } catch (error) {
        avisoConexion.classList.remove('d-none');
    }

    function escapar(texto) {
        return $('<span>').text(texto ?? '').html();
    }

    function capitalizar(texto) {
        const valor = String(texto ?? '');
        return valor.charAt(0).toUpperCase() + valor.slice(1);
    }

    function formatearFecha(valor) {
        if (!valor) return 'Sin fecha';
        const fecha = new Date(valor);
        return Number.isNaN(fecha.getTime()) ? 'Sin fecha' : fecha.toLocaleString('es-PE', { dateStyle: 'short', timeStyle: 'short' });
    }

    function etiqueta(valor, tipo, esEstado) {
        if (tipo !== 'display') return valor;
        const colores = esEstado
            ? { 'pendiente': 'ambar', 'en proceso': 'azul', 'resuelto': 'verde' }
            : { 'baja': 'verde', 'media': 'ambar', 'alta': 'rojo' };
        return '<span class="etiqueta tono-' + (colores[valor] || 'gris') + '">' + escapar(capitalizar(valor)) + '</span>';
    }

    const columnas = [
        { data: 'id', width: '45px' },
        { data: 'title', className: 'titulo-tabla', render: $.fn.dataTable.render.text() }
    ];

    if (administracion) {
        columnas.push({
            data: 'user', className: 'solicitante-tabla',
            render: function (usuario, tipo) {
                const nombre = usuario?.name || 'Usuario no disponible';
                const correo = usuario?.email || '';
                return tipo === 'display' ? escapar(nombre) + '<small>' + escapar(correo) + '</small>' : nombre + ' ' + correo;
            }
        });
    }

    columnas.push(
        { data: 'category', render: function (valor, tipo) { return tipo === 'display' ? escapar(capitalizar(valor)) : valor; } },
        { data: 'priority', render: function (valor, tipo) { return etiqueta(valor, tipo, false); } },
        { data: 'status', render: function (valor, tipo) { return etiqueta(valor, tipo, true); } },
        { data: 'updated_at', render: function (valor, tipo) { return tipo === 'display' ? escapar(formatearFecha(valor)) : valor; } },
        {
            data: null, orderable: false, searchable: false,
            render: function (valor, tipo, solicitud) {
                if (tipo !== 'display') return '';
                const identificador = Number(solicitud.id);
                if (!Number.isSafeInteger(identificador) || identificador < 1) return '';
                let acciones = '<button type="button" class="btn btn-light btn-sm" data-accion="ver" data-id="' + identificador + '" aria-label="Ver solicitud ' + identificador + '" title="Ver detalle"><i class="bi bi-eye" aria-hidden="true"></i></button>';
                if (administracion) {
                    acciones += '<button type="button" class="btn btn-outline-primary btn-sm" data-accion="estado" data-id="' + identificador + '" aria-label="Cambiar estado de solicitud ' + identificador + '" title="Cambiar estado"><i class="bi bi-arrow-repeat" aria-hidden="true"></i></button>';
                } else {
                    acciones += '<button type="button" class="btn btn-outline-primary btn-sm" data-accion="editar" data-id="' + identificador + '" aria-label="Editar solicitud ' + identificador + '" title="Editar"><i class="bi bi-pencil" aria-hidden="true"></i></button>';
                    acciones += '<button type="button" class="btn btn-outline-danger btn-sm" data-accion="eliminar" data-id="' + identificador + '" aria-label="Eliminar solicitud ' + identificador + '" title="Eliminar"><i class="bi bi-trash" aria-hidden="true"></i></button>';
                }
                return '<div class="acciones-tabla">' + acciones + '</div>';
            }
        }
    );

    const tabla = $('#tablaSolicitudes').DataTable({
        data: datosIniciales, columns: columnas, pageLength: 10,
        lengthMenu: [10, 20, 30, 50], order: [[0, 'desc']], autoWidth: false,
        language: {
            emptyTable: 'No hay solicitudes para mostrar.', info: 'Mostrando _START_ a _END_ de _TOTAL_ solicitudes',
            infoEmpty: 'Sin solicitudes', infoFiltered: '(filtradas de _MAX_ en total)',
            lengthMenu: 'Mostrar _MENU_', search: 'Buscar:', zeroRecords: 'No se encontraron coincidencias.',
            paginate: { first: 'Primera', last: 'Última', next: 'Siguiente', previous: 'Anterior' },
            aria: { orderable: 'Ordenar por esta columna', orderableReverse: 'Invertir orden de esta columna' }
        }
    });

    function actualizarContadores(totales) {
        if (!administracion || !totales) return;
        document.querySelectorAll('[data-contador]').forEach(function (elemento) {
            elemento.textContent = Number(totales[elemento.dataset.contador] || 0).toLocaleString('es-PE');
        });
    }

    function actualizarListado(forzar = false) {
        if (peticionActual && !forzar) return;
        const peticion = ++numeroPeticion;
        if (peticionActual) peticionActual.abort();
        const estado = filtroEstado ? filtroEstado.value : '';
        peticionActual = $.ajax({ url: panel.dataset.listado, method: 'GET', data: administracion ? { status: estado } : {} })
            .done(function (respuesta) {
                if (peticion !== numeroPeticion || !Array.isArray(respuesta.data)) return;
                const pagina = tabla.page();
                tabla.clear().rows.add(respuesta.data).draw(false);
                const paginas = tabla.page.info().pages;
                if (paginas > 0 && pagina >= paginas) tabla.page(paginas - 1).draw('page');
                actualizarContadores(respuesta.counts);
                avisoConexion.classList.add('d-none');
                estadoActualizacion.textContent = 'Actualizado a las ' + new Date().toLocaleTimeString('es-PE', { hour: '2-digit', minute: '2-digit' });
            })
            .fail(function (respuesta, motivo) {
                if (peticion !== numeroPeticion || motivo === 'abort') return;
                avisoConexion.textContent = respuesta.status === 401 || respuesta.status === 419
                    ? 'La sesión venció. Conserva tu borrador e inicia sesión nuevamente.'
                    : 'No se pudo actualizar el listado. Se conservan los datos visibles.';
                avisoConexion.classList.remove('d-none');
            })
            .always(function () { if (peticion === numeroPeticion) peticionActual = null; });
    }

    function limpiarErrores(formulario) {
        $(formulario).find('.is-invalid').removeClass('is-invalid').removeAttr('aria-invalid').removeAttr('aria-describedby');
        $(formulario).find('[data-error]').text('');
        $(formulario).find('.errores-formulario').empty().addClass('d-none');
    }

    function erroresFormulario(formulario, respuesta) {
        limpiarErrores(formulario);
        const resumen = $(formulario).find('.errores-formulario');
        if (respuesta.status !== 422 || !respuesta.responseJSON?.errors) {
            resumen.text(mensajeError(respuesta)).removeClass('d-none');
            return;
        }
        resumen.text('Revisa los campos indicados. Tus datos se conservan para corregirlos.').removeClass('d-none');
        Object.entries(respuesta.responseJSON.errors).forEach(function ([campo, mensajes]) {
            const entrada = $(formulario).find('[name]').filter(function () { return this.name === campo; });
            const mensaje = $(formulario).find('[data-error]').filter(function () { return this.dataset.error === campo; });
            entrada.addClass('is-invalid').attr('aria-invalid', 'true');
            if (mensaje.length) {
                mensaje.text(mensajes[0]);
                entrada.attr('aria-describedby', mensaje.attr('id'));
            } else {
                resumen.append($('<p class="mb-0 mt-1">').text(mensajes[0]));
            }
        });
        $(formulario).find('.is-invalid').first().trigger('focus');
    }

    function abrirFormulario(solicitud = null) {
        solicitudEditada = solicitud?.id || null;
        formularioSolicitud.reset();
        limpiarErrores(formularioSolicitud);
        document.getElementById('tituloModalSolicitud').textContent = solicitud ? 'Editar solicitud #' + solicitud.id : 'Nueva solicitud';
        ['title', 'description', 'category', 'priority'].forEach(function (campo) {
            formularioSolicitud.elements[campo].value = solicitud?.[campo] ?? ({ category: 'hardware', priority: 'media' }[campo] || '');
        });
        modalSolicitud.show();
    }

    function abrirDetalle(solicitud) {
        $('#detalleNumero').text('SOLICITUD #' + solicitud.id);
        $('#detalleTitulo').text(solicitud.title);
        $('#detalleDescripcion').text(solicitud.description);
        $('#detalleCategoria').text(capitalizar(solicitud.category));
        $('#detallePrioridad').text(capitalizar(solicitud.priority));
        $('#detalleEstado').text(capitalizar(solicitud.status));
        $('#detalleCreacion').text(formatearFecha(solicitud.created_at));
        $('#detalleActualizacion').text(formatearFecha(solicitud.updated_at));
        $('#detallePropietario').toggleClass('d-none', !solicitud.user);
        $('#detalleUsuario').text(solicitud.user?.name || '');
        $('#detalleCorreo').text(solicitud.user?.email || '');
        modalDetalle.show();
    }

    function abrirEstado(solicitud) {
        solicitudEstado = solicitud.id;
        limpiarErrores(formularioEstado);
        $('#estadoTitulo').text('#' + solicitud.id + ' · ' + solicitud.title);
        formularioEstado.elements.status.value = solicitud.status;
        modalEstado.show();
    }

    function eliminarSolicitud(identificador) {
        Swal.fire({
            icon: 'warning', title: '¿Eliminar esta solicitud?', text: 'Esta acción no se puede deshacer.',
            showCancelButton: true, confirmButtonText: 'Sí, eliminar', cancelButtonText: 'Cancelar',
            confirmButtonColor: '#b42336', cancelButtonColor: '#64748b', showLoaderOnConfirm: true,
            allowOutsideClick: function () { return !Swal.isLoading(); },
            preConfirm: function () {
                return $.ajax({ url: base + '/' + identificador, method: 'DELETE' })
                    .catch(function (respuesta) { Swal.showValidationMessage(mensajeError(respuesta)); return false; });
            }
        }).then(function (resultado) {
            if (!resultado.isConfirmed || !resultado.value) return;
            actualizarListado(true);
            mostrarExito(resultado.value.message || 'Solicitud eliminada.');
        });
    }

    $('#nuevaSolicitud').on('click', function () {
        numeroDetalle++;
        abrirFormulario();
    });
    $('#tablaSolicitudes').on('click', '[data-accion]', function () {
        const identificador = Number(this.dataset.id);
        const accion = this.dataset.accion;
        if (!Number.isSafeInteger(identificador) || identificador < 1) return;
        if (accion === 'eliminar') { eliminarSolicitud(identificador); return; }
        const detalle = ++numeroDetalle;
        $.getJSON(base + '/' + identificador)
            .done(function (respuesta) {
                if (detalle !== numeroDetalle) return;
                if (accion === 'ver') abrirDetalle(respuesta.ticket);
                if (accion === 'editar') abrirFormulario(respuesta.ticket);
                if (accion === 'estado') abrirEstado(respuesta.ticket);
            })
            .fail(mostrarError);
    });

    $(formularioSolicitud).on('submit', function (evento) {
        evento.preventDefault();
        if (!this.reportValidity()) return;
        limpiarErrores(this);
        const boton = $(this).find('[type="submit"]');
        boton.prop('disabled', true);
        $.ajax({
            url: solicitudEditada ? base + '/' + solicitudEditada : panel.dataset.crear,
            method: solicitudEditada ? 'PUT' : 'POST', data: $(this).serialize()
        }).done(function (respuesta) {
            modalSolicitud.hide();
            actualizarListado(true);
            mostrarExito(respuesta.message || 'Solicitud guardada.');
        }).fail(function (respuesta) {
            erroresFormulario(formularioSolicitud, respuesta);
        }).always(function () { boton.prop('disabled', false); });
    });

    if (administracion) {
        $(formularioEstado).on('submit', function (evento) {
            evento.preventDefault();
            limpiarErrores(this);
            const boton = $(this).find('[type="submit"]');
            boton.prop('disabled', true);
            $.ajax({ url: base + '/' + solicitudEstado + '/status', method: 'PATCH', data: $(this).serialize() })
                .done(function (respuesta) {
                    modalEstado.hide();
                    actualizarListado(true);
                    mostrarExito(respuesta.message || 'Estado actualizado.');
                })
                .fail(function (respuesta) { erroresFormulario(formularioEstado, respuesta); })
                .always(function () { boton.prop('disabled', false); });
        });
        $(filtroEstado).on('change', function () { actualizarListado(true); });
        $('#limpiarFiltros').on('click', function () {
            filtroEstado.value = '';
            tabla.search('').columns().search('');
            actualizarListado(true);
        });
        // El refresco solo cambia la tabla y los totales; no toca los formularios abiertos.
        const intervalo = window.setInterval(function () { if (!document.hidden) actualizarListado(); }, 5000);
        window.addEventListener('pagehide', function () { window.clearInterval(intervalo); });
    }

    actualizarListado();
});
