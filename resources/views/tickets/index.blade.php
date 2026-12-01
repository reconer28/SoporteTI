@extends('layouts.app')
@section('content')
<h1>Mis solicitudes</h1><a class="button" href="{{ route('tickets.create') }}">Nueva solicitud</a>
<div class="table-wrap"><table><thead><tr><th>Título</th><th>Categoría</th><th>Prioridad</th><th>Estado</th><th>Acciones</th></tr></thead><tbody>
@forelse($tickets as $ticket)<tr><td>{{ $ticket->title }}</td><td>{{ $ticket->category }}</td><td>{{ $ticket->priority }}</td><td>{{ $ticket->status }}</td>
<td><a href="{{ route('tickets.show', $ticket) }}">Ver</a> · <a href="{{ route('tickets.edit', $ticket) }}">Editar</a></td></tr>
@empty<tr><td colspan="5">Todavía no tienes solicitudes.</td></tr>@endforelse
</tbody></table></div>{{ $tickets->links('pagination') }}
@endsection

