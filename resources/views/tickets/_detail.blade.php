<span class="etiqueta-seccion">SOLICITUD #{{ $solicitud->id }}</span>
<h1 class="h3 mt-2">{{ $solicitud->title }}</h1>
<p class="descripcion-solicitud my-4">{{ $solicitud->description }}</p>
<dl class="row ficha-solicitud">
    <dt class="col-sm-4">Categoría</dt>
    <dd class="col-sm-8">{{ ucfirst($solicitud->category) }}</dd>
    <dt class="col-sm-4">Prioridad</dt>
    <dd class="col-sm-8">{{ ucfirst($solicitud->priority) }}</dd>
    <dt class="col-sm-4">Estado</dt>
    <dd class="col-sm-8">{{ ucfirst($solicitud->status) }}</dd>
    <dt class="col-sm-4">Fecha de registro</dt>
    <dd class="col-sm-8">{{ $solicitud->created_at?->format('d/m/Y H:i') ?? 'Sin fecha' }}</dd>
    <dt class="col-sm-4">Última actualización</dt>
    <dd class="col-sm-8">{{ $solicitud->updated_at?->format('d/m/Y H:i') ?? 'Sin fecha' }}</dd>
</dl>
