@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Panel Administrador</h1>
    {{--PANEL DE INICIO ADMIN--}}

    {{--CONTADOR DE EQUIPOS, JUGADORES Y PAGOS--}}
    <div class="row">
        <div class="col-md-4">
            <div class="card text-center mb-3 shadow-sm">
                <div class="card-header bg-primary text-white">Equipos</div>
                <div class="card-body">
                    <h3>{{ \App\Models\Equipo::count() }}</h3>
                    <a href="{{ route('admin.equipos') }}" class="btn btn-primary">Ver Equipos</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center mb-3 shadow-sm">
                <div class="card-header bg-primary text-white">Jugadores</div>
                <div class="card-body">
                    <h3>{{ \App\Models\Jugador::count() }}</h3>
                    <a href="{{ route('admin.jugadores') }}" class="btn btn-primary">Ver Jugadores</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center mb-3 shadow-sm">
                <div class="card-header bg-primary text-white">Pagos</div>
                <div class="card-body">
                    <h3>{{ \App\Models\Pago::count() }}</h3>
                    <a href="{{ route('admin.pagos') }}" class="btn btn-primary">Ver Pagos</a>
                </div>
            </div>
        </div>
    </div>

    {{--FINAL DE TEMPORADA--}}
    <div class="card border-danger mt-4 shadow-sm">
        <div class="card-header bg-danger text-white">
            <h5 class="mb-0">Gestión de Cambio de Temporada</h5>
        </div>
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <p class="mb-1"><strong>Acciones de fin de curso:</strong></p>
                    <p class="text-muted small mb-0">Genera el reporte histórico antes de liberar a los jugadores. Esta acción dejará a todos los jugadores "Sin Equipo".</p>
                </div>
                <div class="col-md-4 text-end">
                    {{--BOTÓN QUE GENERA PDF--}}
                    <a href="{{ route('admin.equipos.reporte_final') }}" class="btn btn-outline-dark btn-sm me-2">Ver Reporte PDF</a>
                    {{--BOTÓN REINICIAR TEMPORADA--}}
                    <form action="{{ route('admin.equipos.reiniciar_temporada') }}" method="POST" class="d-inline" onsubmit="return confirm('¿ESTÁS SEGURO? Se borrarán las asignaciones de todos los jugadores. Asegúrate de guardar el PDF primero.')">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm">Reiniciar Temporada</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection