<!DOCTYPE html>
<html>
<head>
    <title>Club Deportivo</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary shadow-sm">
        <div class="container-fluid">
            {{-- Si es admin, el logo lleva al panel de admin. Si no, a la raíz --}}
            <a class="navbar-brand fw-bold" href="{{ session('usuario_rol') === 'admin' ? route('admin.index') : url('/') }}">
                CLUB DEPORTIVO
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                    @if(session()->has('usuario_rol'))
                    
                        {{-- Sección para ADMINISTRADOR --}}
                        @if(session('usuario_rol') === 'admin')
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="{{ session('usuario_rol') === 'admin' ? route('admin.index') : url('/') }}">
                                    Inicio
                                </a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Gestión Club
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('admin.jugadores') }}">Lista de Jugadores</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.entrenadores') }}">Lista de Entrenadores</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.equipos') }}">Equipos del Club</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.pagos') }}">Control de Pagos</a></li>
                                </ul>
                            </li>
                        @endif

                        {{-- Sección para ENTRENADOR --}}
                        @if(session('usuario_rol') === 'entrenador')
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Gestión Técnica
                                </a>
                                <ul class="dropdown-menu">
                                    <li class="nav-item"><a class="dropdown-item" href="{{ route('entrenadores.index') }}">Mis Equipos</a></li>
                                    <li class="nav-item"><a class="dropdown-item" href="{{ route('partidos.index') }}">Calendario de Partidos</a></li>
                                </ul>
                            </li>
                        @endif

                        {{-- Sección para JUGADOR --}}
                        @if(session('usuario_rol') === 'jugador')
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('jugadores.index') }}">Mi Perfil</a>
                            </li>
                        @endif

                    @endif
                </ul>

                {{-- Lado derecho: Login / Logout --}}
                <div class="d-flex align-items-center">
                    @if(!session()->has('usuario_rol'))
                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">Iniciar Sesión</a>
                    @else
                        <span class="me-3 text-secondary small">Hola, <strong>{{ session('usuario_nombre') }}</strong></span>
                        <a href="{{ route('logout') }}" class="btn btn-sm btn-outline-danger">Cerrar Sesión</a>
                    @endif
                </div>

            </div>
        </div>
    </nav>

    <div class="container mt-4">
        @yield('content')
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>