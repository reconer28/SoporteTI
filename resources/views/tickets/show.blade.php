@extends('layouts.app')
@section('content')<section class="card">@include('tickets._detail')
<a href="{{ route('tickets.edit', $ticket) }}">Editar</a> · <a href="{{ route('tickets.index') }}">Volver</a>
<form method="POST" action="{{ route('tickets.destroy', $ticket) }}" onsubmit="return confirm('¿Eliminar esta solicitud?')">@csrf @method('DELETE')<button class="danger">Eliminar solicitud</button></form>
</section>@endsection
