@extends('layouts.app')

@section('content')
<div class="container py-4">
    {{-- CABECERA DE PERFIL --}}
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h1 class="display-5 fw-bold">Hola, {{ $jugador->usuario->name }} 👋</h1>
            <p class="lead text-muted">
                <span class="badge bg-dark">{{ $jugador->posicion ?? 'Sin posición' }}</span> 
                | Dorsal: <strong>{{ $jugador->dorsal ?? 'S/N' }}</strong> 
                | Estado: <span class="text-success fw-bold">{{ ucfirst($jugador->estado) }}</span>
            </p>
        </div>
        <a href="{{ route('login') }}" class="btn btn-outline-danger shadow-sm">Cerrar sesión</a>
    </div>

    {{-- ACCESOS RÁPIDOS --}}
    <div class="row g-4 mb-5">
        <div class="col-md-6">
            <div class="card bg-warning border-0 shadow-sm h-100 btn-card" data-bs-toggle="modal" data-bs-target="#modalDeudas" style="cursor: pointer;">
                <div class="card-body text-center py-4">
                    <h2 class="mb-1">💰</h2>
                    <h4 class="fw-bold mb-0">Mis Deudas y Pagos</h4>
                    <small>Consulta tus cuotas pendientes</small>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card bg-info border-0 shadow-sm h-100 btn-card text-white" data-bs-toggle="modal" data-bs-target="#modalStats" style="cursor: pointer;">
                <div class="card-body text-center py-4">
                    <h2 class="mb-1">📊</h2>
                    <h4 class="fw-bold mb-0">Mi Resumen Individual</h4>
                    <small>Goles, minutos y tarjetas</small>
                </div>
            </div>
        </div>
    </div>

    {{-- RANKING ESTADÍSTICO DEL EQUIPO --}}
    <div class="card border-0 shadow-lg">
        <div class="card-header bg-dark text-white py-3">
            <h5 class="mb-0 fw-bold">🏆 Ranking del Equipo: {{ $equipo->nombre ?? 'Sin Equipo' }}</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Jugador</th>
                        
                        {{-- Columna Goles --}}
                        <th class="text-center">
                            <a href="{{ route('jugadores.index', ['sort' => 'total_goles', 'direction' => request('sort') == 'total_goles' && request('direction') == 'asc' ? 'desc' : 'asc']) }}" class="text-decoration-none text-dark">
                                Goles @if(request('sort') == 'total_goles') {{ request('direction') == 'asc' ? '▲' : '▼' }} @endif
                            </a>
                        </th>

                        {{-- Columna Asistencias --}}
                        <th class="text-center">
                            <a href="{{ route('jugadores.index', ['sort' => 'total_asistencias', 'direction' => request('sort') == 'total_asistencias' && request('direction') == 'asc' ? 'desc' : 'asc']) }}" class="text-decoration-none text-dark">
                                Asist. @if(request('sort') == 'total_asistencias') {{ request('direction') == 'asc' ? '▲' : '▼' }} @endif
                            </a>
                        </th>

                        {{-- Columna Minutos --}}
                        <th class="text-center">
                            <a href="{{ route('jugadores.index', ['sort' => 'total_minutos', 'direction' => request('sort') == 'total_minutos' && request('direction') == 'asc' ? 'desc' : 'asc']) }}" class="text-decoration-none text-dark">
                                Minutos @if(request('sort') == 'total_minutos') {{ request('direction') == 'asc' ? '▲' : '▼' }} @endif
                            </a>
                        </th>

                        {{-- Columna Amarillas --}}
                        <th class="text-center">
                            <a href="{{ route('jugadores.index', ['sort' => 'total_amarillas', 'direction' => request('sort') == 'total_amarillas' && request('direction') == 'asc' ? 'desc' : 'asc']) }}" class="text-decoration-none text-dark">
                                🟨 @if(request('sort') == 'total_amarillas') {{ request('direction') == 'asc' ? '▲' : '▼' }} @endif
                            </a>
                        </th>

                        {{-- Columna Rojas --}}
                        <th class="text-center">
                            <a href="{{ route('jugadores.index', ['sort' => 'total_rojas', 'direction' => request('sort') == 'total_rojas' && request('direction') == 'asc' ? 'desc' : 'asc']) }}" class="text-decoration-none text-dark">
                                🟥 @if(request('sort') == 'total_rojas') {{ request('direction') == 'asc' ? '▲' : '▼' }} @endif
                            </a>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jugadores as $index => $companero)
                    <tr @if($companero->id == $jugador->id) class="table-primary border-primary" @endif>
                        <td class="ps-4 fw-bold text-muted">{{ $index + 1 }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ $companero->usuario->name }}</div>
                            <small class="text-muted text-uppercase" style="font-size: 0.7rem;">{{ $companero->posicion }}</small>
                        </td>
                        <td class="text-center fw-bold text-primary">{{ $companero->total_goles ?? 0 }}</td>
                        <td class="text-center text-success">{{ $companero->total_asistencias ?? 0 }}</td>
                        <td class="text-center text-muted">{{ $companero->total_minutos ?? 0 }}'</td>
                        <td class="text-center">
                            <span class="badge bg-warning text-dark">{{ $companero->total_amarillas ?? 0 }}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-danger">{{ $companero->total_rojas ?? 0 }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">No hay datos de compañeros disponibles.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

    {{-- MODAL DE MIS ESTADÍSTICAS PROPIAS --}}
    <div class="modal fade" id="modalStats" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title fw-bold">📊 Mis Estadísticas Temporada</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <p class="text-muted mb-0">Partidos Jugados</p>
                        <h1 class="display-4 fw-bold text-dark">{{ $statsTotales['partidos'] }}</h1>
                        <span class="badge bg-secondary">{{ $statsTotales['minutos'] }} minutos totales</span>
                    </div>

                    <div class="row text-center g-3">
                        <div class="col-6">
                            <div class="p-3 border rounded-3 bg-light">
                                <h3 class="mb-0">{{ $statsTotales['goles'] }}</h3>
                                <small class="text-uppercase fw-bold text-muted">Goles</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 border rounded-3 bg-light">
                                <h3 class="mb-0">{{ $statsTotales['asistencias'] }}</h3>
                                <small class="text-uppercase fw-bold text-muted">Asistencias</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 border rounded-3 bg-light border-warning-subtle">
                                <h3 class="mb-0 text-warning">{{ $statsTotales['amarillas'] }}</h3>
                                <small class="text-uppercase fw-bold text-muted">Amarillas</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 border rounded-3 bg-light border-danger-subtle">
                                <h3 class="mb-0 text-danger">{{ $statsTotales['rojas'] }}</h3>
                                <small class="text-uppercase fw-bold text-muted">Rojas</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary w-100" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL DE DEUDAS --}}
    <div class="modal fade" id="modalDeudas" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title fw-bold">Mis Pagos y Deudas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Concepto</th>
                                <th>Importe</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pagos as $pago)
                            <tr>
                                <td>{{ $pago->concepto }}</td>
                                <td>{{ number_format($pago->importe, 2) }} €</td>
                                <td>
                                    <span class="badge bg-{{ $pago->estado == 'pagado' ? 'success' : 'danger' }}">
                                        {{ strtoupper(str_replace('_', ' ', $pago->estado)) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center">No tienes pagos registrados.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>


@endsection

<style>
    .btn-card { transition: transform 0.2s, box-shadow 0.2s; }
    .btn-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
</style>