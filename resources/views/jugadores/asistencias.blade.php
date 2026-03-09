@extends('layouts.app')

@section('content')
<div class="container">

    <h2>Confirmar Asistencia</h2>

    <div class="card mb-4">
        <div class="card-body">
            <h4>Jugador: {{ $jugador->nombre }}</h4>

            @if($entrenamiento)
                <p><strong>Entrenamiento:</strong> {{ $entrenamiento->fecha }}</p>
            @else
                <p>No hay entrenamientos disponibles.</p>
            @endif
        </div>
    </div>

    @if($entrenamiento)
        <form method="POST" action="{{ route('asistencias.confirmar', $jugador->id) }}">
            @csrf

            <div class="form-check">
                <input class="form-check-input"
                       type="radio"
                       name="asistencia"
                       value="1"
                       id="asiste"
                       required>
                <label class="form-check-label" for="asiste">
                    Confirmar asistencia
                </label>
            </div>

            <div class="form-check mb-3">
                <input class="form-check-input"
                       type="radio"
                       name="asistencia"
                       value="0"
                       id="no_asiste">
                <label class="form-check-label" for="no_asiste">
                    No asistiré
                </label>
            </div>

            <button type="submit" class="btn btn-primary">
                Guardar
            </button>
        </form>
    @endif

    @if(session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif

</div>
@endsection