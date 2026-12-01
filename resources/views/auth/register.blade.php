@extends('layouts.app')
@section('content')
<section class="card narrow"><h1>Crear cuenta</h1><form method="POST" action="{{ route('register') }}">@csrf
<label>Nombre<input name="name" value="{{ old('name') }}" required maxlength="100" autocomplete="name"></label><label>Correo electrónico<input type="email" name="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email"></label>
<label>Contraseña<input type="password" name="password" required autocomplete="new-password"></label><label>Confirmar contraseña<input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password"></label><p>Mínimo 8 caracteres.</p><button>Crear cuenta</button></form></section>
@endsection
