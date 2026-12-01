<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', 'SoporteTI') · SoporteTI</title>
        <link rel="icon" href="{{ asset('images/logo.svg') }}" type="image/svg+xml">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/datatables.net-bs5@2.3.5/css/dataTables.bootstrap5.min.css">
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    </head>
    <body class="@auth sesion-activa @else sesion-publica @endauth">
        <a class="visually-hidden-focusable salto-contenido" href="#contenido">Ir al contenido</a>
        @auth
            <aside class="offcanvas-lg offcanvas-start barra-lateral" tabindex="-1" id="menuLateral" aria-labelledby="tituloMenu">
                <div class="offcanvas-header">
                    <a class="marca" href="{{ route('home') }}" id="tituloMenu">
                        <img src="{{ asset('images/logo.svg') }}" alt="" width="42" height="42">
                        <span>
                            Soporte
                            <span class="marca-acento">TI</span>
                            <small>Mesa de ayuda</small>
                        </span>
                    </a>
                    <button type="button" class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#menuLateral" aria-label="Cerrar menú"></button>
                </div>
                <div class="offcanvas-body d-flex flex-column">
                    <p class="rotulo-menu">PRINCIPAL</p>
                    <nav class="nav flex-column gap-2" aria-label="Navegación principal">
                        @if (auth()->user()->role === 'user')
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            <i class="bi bi-grid" aria-hidden="true"></i>
                            Inicio
                        </a>
                        <a class="nav-link {{ request()->routeIs('tickets.*') ? 'active' : '' }}" href="{{ route('tickets.index') }}">
                            <i class="bi bi-ticket-detailed" aria-hidden="true"></i>
                            Mis solicitudes
                        </a>
                        @endif
                        @if (auth()->user()->role === 'admin')
                            <a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.tickets.index') }}">
                                <i class="bi bi-speedometer2" aria-hidden="true"></i>
                                Administración
                            </a>
                        @endif
                    </nav>
                    <div class="pie-menu mt-auto">
                        <i class="bi bi-shield-check" aria-hidden="true"></i>
                        <span>
                            Soporte para nuestra
                            <br>
                            comunidad educativa
                        </span>
                    </div>
                </div>
            </aside>
        @endauth
        <div class="area-aplicacion">
            <header class="barra-superior">
                <div class="d-flex align-items-center gap-3">
                    @auth
                        <button class="btn btn-light d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#menuLateral" aria-controls="menuLateral" aria-label="Abrir menú">
                            <i class="bi bi-list" aria-hidden="true"></i>
                        </button>
                        <span class="text-secondary small d-none d-sm-inline">Centro de soporte técnico</span>
                    @else
                        <a class="marca marca-publica" href="{{ route('home') }}">
                            <img src="{{ asset('images/logo.svg') }}" alt="" width="38" height="38">
                            <span>SoporteTI</span>
                        </a>
                    @endauth
                </div>
                <nav class="d-flex align-items-center gap-2 gap-sm-3" aria-label="Cuenta de usuario">
                    @auth
                        <div class="usuario-resumen text-end">
                            <span class="fw-semibold d-block">{{ auth()->user()->name }}</span>
                            <small class="text-secondary">{{ auth()->user()->role === 'admin' ? 'Administrador' : 'Usuario' }}</small>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-outline-secondary btn-sm" type="submit">
                                <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                                <span class="d-none d-sm-inline">Salir</span>
                                <span class="visually-hidden d-sm-none">Cerrar sesión</span>
                            </button>
                        </form>
                    @else
                        <a class="btn btn-link text-decoration-none" href="{{ route('login') }}">Ingresar</a>
                        <a class="btn btn-primary btn-sm" href="{{ route('register') }}">Crear cuenta</a>
                    @endauth
                </nav>
            </header>
            <main class="contenido" id="contenido">
                @if (session('success'))
                    <div class="alert alert-success alerta-exito" role="status" data-mensaje="{{ session('success') }}">{{ session('success') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <strong>Revisa los datos ingresados.</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @yield('content')
            </main>
            <footer class="pie-pagina">
                SoporteTI
                <span>·</span>
                Atención y seguimiento de solicitudes
            </footer>
        </div>
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/datatables.net@2.3.5/js/dataTables.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/datatables.net-bs5@2.3.5/js/dataTables.bootstrap5.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.26.26/dist/sweetalert2.all.min.js"></script>
        <script src="{{ asset('js/solicitudes.js') }}"></script>
        @stack('scripts')
    </body>
</html>
