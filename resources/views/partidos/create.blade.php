@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="mb-4">
                <a href="{{ route('entrenadores.show', $equipo->id) }}" class="text-decoration-none text-secondary">
                    ← Volver al equipo
                </a>
                <h1 class="fw-bold mt-2">Programar Partido para {{ $equipo->nombre }}</h1>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('partidos.store') }}" method="POST">
                        @csrf
                        {{-- Enviamos el ID del equipo oculto --}}
                        <input type="hidden" name="equipo_id" value="{{ $equipo->id }}">

                        <div class="mb-3">
                            <label class="form-label fw-bold">Equipo Rival</label>
                            <input type="text" name="rival" class="form-control" placeholder="Nombre del oponente" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Fecha</label>
                                <input type="date" name="fecha" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Hora</label>
                                <input type="time" name="hora" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Lugar</label>
                            <input type="text" name="lugar" class="form-control" placeholder="Estadio, polideportivo o dirección" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Tipo de Competición</label>
                            <select name="tipo" class="form-select">
                                <option value="liga">Liga</option>
                                <option value="copa">Copa</option>
                                <option value="amistoso">Amistoso</option>
                            </select>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">Guardar Partido</button>
                            <a href="{{ route('entrenadores.show', $equipo->id) }}" class="btn btn-light">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection