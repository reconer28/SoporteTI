<h1>{{ $ticket->title }}</h1><p class="description">{{ $ticket->description }}</p>
<dl><dt>Categoría</dt><dd>{{ $ticket->category }}</dd><dt>Prioridad</dt><dd>{{ $ticket->priority }}</dd><dt>Estado</dt><dd>{{ $ticket->status }}</dd><dt>Registrada el</dt><dd>{{ $ticket->created_at->format('d/m/Y H:i') }}</dd></dl>
