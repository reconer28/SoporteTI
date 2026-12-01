<label>Título<input name="title" value="{{ old('title', $ticket->title ?? '') }}" maxlength="255" required></label>
<label>Descripción<textarea name="description" rows="5" maxlength="10000" required>{{ old('description', $ticket->description ?? '') }}</textarea></label>
@foreach(['category' => ['Categoría', \App\Models\SupportTicket::CATEGORIES], 'priority' => ['Prioridad', \App\Models\SupportTicket::PRIORITIES], 'status' => ['Estado', \App\Models\SupportTicket::STATUSES]] as $field => [$label, $options])
<label>{{ $label }}<select name="{{ $field }}" required>
@foreach($options as $option)<option value="{{ $option }}" @selected(old($field, $ticket->$field ?? ($field === 'status' ? 'pendiente' : '')) === $option)>{{ ucfirst($option) }}</option>@endforeach
</select></label>@endforeach
<button>Guardar solicitud</button> <a href="{{ route('tickets.index') }}">Cancelar</a>
