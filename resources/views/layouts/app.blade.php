<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Soporte técnico')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>
    <header>
        <div class="container"><a href="{{ route('home') }}">Soporte técnico</a>
            <nav>
                @auth
                    <a href="{{ route('tickets.index') }}">Mis solicitudes</a>
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.tickets.index') }}">Panel administrador</a>
                    @endif
                    <span>{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button>Salir</button></form>
                @else<a href="{{ route('login') }}">Ingresar</a><a
                    href="{{ route('register') }}">Registrarse</a>@endauth
            </nav>
        </div>
    </header>
    <main class="container">
        @if (session('success'))
            <p class="success" role="status">{{ session('success') }}</p>
        @endif
        @if ($errors->any())
            <div class="errors" role="alert"><strong>Revisa los datos:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>
</body>

</html>
