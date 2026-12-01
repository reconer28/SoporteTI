<form method="POST" action="{{ route('admin.tickets.status', $ticket) }}" class="inline">@csrf @method('PATCH')
<label>Estado de solicitud #{{ $ticket->id }}<select name="status">@foreach(\App\Models\SupportTicket::STATUSES as $option)<option @selected($ticket->status === $option) value="{{ $option }}">{{ ucfirst($option) }}</option>@endforeach</select></label><button>Actualizar</button></form>
