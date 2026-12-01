@php($prefijo = $prefijo ?? 'solicitud')
<div class="mb-3">
    <label class="form-label" for="{{ $prefijo }}-titulo">Título</label>
    <input class="form-control" name="title" id="{{ $prefijo }}-titulo" value="{{ old('title', $solicitud->title ?? '') }}" maxlength="255" required>
    <div class="invalid-feedback" data-error="title" id="{{ $prefijo }}-error-title"></div>
</div>
<div class="mb-3">
    <label class="form-label" for="{{ $prefijo }}-descripcion">Descripción</label>
    <textarea class="form-control" name="description" id="{{ $prefijo }}-descripcion" rows="4" maxlength="10000" required>{{ old('description', $solicitud->description ?? '') }}</textarea>
    <div class="invalid-feedback" data-error="description" id="{{ $prefijo }}-error-description"></div>
</div>
<div class="row g-3">
    <div class="col-sm-6">
        <label class="form-label" for="{{ $prefijo }}-categoria">Categoría</label>
        <select class="form-select" name="category" id="{{ $prefijo }}-categoria" required>
            @foreach (\App\Models\SupportTicket::CATEGORIES as $categoria)
                <option value="{{ $categoria }}" @selected(old('category', $solicitud->category ?? 'hardware') === $categoria)>{{ ucfirst($categoria) }}</option>
            @endforeach
        </select>
        <div class="invalid-feedback" data-error="category" id="{{ $prefijo }}-error-category"></div>
    </div>
    <div class="col-sm-6">
        <label class="form-label" for="{{ $prefijo }}-prioridad">Prioridad</label>
        <select class="form-select" name="priority" id="{{ $prefijo }}-prioridad" required>
            @foreach (\App\Models\SupportTicket::PRIORITIES as $prioridad)
                <option value="{{ $prioridad }}" @selected(old('priority', $solicitud->priority ?? 'media') === $prioridad)>{{ ucfirst($prioridad) }}</option>
            @endforeach
        </select>
        <div class="invalid-feedback" data-error="priority" id="{{ $prefijo }}-error-priority"></div>
    </div>
</div>
<p class="form-text mt-3 mb-0">
    <i class="bi bi-info-circle me-1" aria-hidden="true"></i>
    Las nuevas solicitudes quedan pendientes. El administrador actualiza su estado.
</p>
