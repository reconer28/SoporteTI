@extends('layouts.app')
@section('content')
<h1>Panel administrador</h1><div class="stats">@foreach(\App\Models\SupportTicket::STATUSES as $state)<div class="card"><strong>{{ $counts[$state] ?? 0 }}</strong><span>{{ ucfirst($state) }}</span></div>@endforeach</div>
<form method="GET" action="{{ route('admin.tickets.index') }}" class="inline"><label>Filtrar por estado<select name="status"><option value="">Todos</option>@foreach(\App\Models\SupportTicket::STATUSES as $option)<option value="{{ $option }}" @selected($status === $option)>{{ ucfirst($option) }}</option>@endforeach</select></label><button>Filtrar</button><a href="{{ route('admin.tickets.index') }}">Limpiar</a></form>
<div class="table-wrap"><table><thead><tr><th>Solicitud</th><th>Usuario</th><th>Prioridad</th><th>Estado</th></tr></thead><tbody>
@forelse($tickets as $ticket)<tr><td><a href="{{ route('admin.tickets.show', $ticket) }}">{{ $ticket->title }}</a></td><td>{{ $ticket->user->name }}<br>{{ $ticket->user->email }}</td><td>{{ $ticket->priority }}</td><td>@include('admin._status')</td></tr>
@empty<tr><td colspan="4">No hay solicitudes para este filtro.</td></tr>@endforelse
</tbody></table></div>{{ $tickets->links('pagination') }}
@endsection

