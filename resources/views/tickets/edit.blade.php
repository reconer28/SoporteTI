@extends('layouts.app')
@section('content')
<section class="card"><h1>Editar solicitud</h1><form method="POST" action="{{ route('tickets.update', $ticket) }}">@csrf @method('PUT')
@include('tickets._form')
</form></section>
@endsection
