@extends('layouts.app')
@section('content')<section class="card">@include('tickets._detail')
<p>Solicitante: {{ $ticket->user->name }} · {{ $ticket->user->email }}</p>
@include('admin._status')<a href="{{ route('admin.tickets.index') }}">Volver al panel</a>
</section>@endsection
