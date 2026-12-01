@extends('layouts.app')
@section('content')
<section class="card"><p>INSTITUCIÓN EDUCATIVA</p><h1>Solicitudes de soporte técnico</h1>
<p>Registra un problema de hardware, software o conexión y consulta el estado de tus solicitudes.</p>
@auth<a class="button" href="{{ route('tickets.index') }}">Ver mis solicitudes</a>
@else<a class="button" href="{{ route('login') }}">Ingresar al sistema</a>@endauth</section>
@endsection
