@extends('layouts.app')
@section('content')
<section class="card narrow"><h1>Iniciar sesión</h1><form method="POST" action="{{ route('login') }}">@csrf
<label>Correo electrónico<input type="email" name="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email"></label>
<label>Contraseña<input type="password" name="password" required autocomplete="current-password"></label><button>Iniciar sesión</button></form></section>
@endsection
