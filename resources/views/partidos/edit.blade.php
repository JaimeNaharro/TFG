@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Editar Partido</h3>
    <form action="{{ route('partidos.update', $partido->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Rival</label>
            <input type="text" name="rival" class="form-control" value="{{ $partido->rival }}" required>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Fecha</label>
                <input type="date" name="fecha" class="form-control" value="{{ $partido->fecha }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Hora</label>
                <input type="time" name="hora" class="form-control" value="{{ $partido->hora }}" required>
            </div>
        </div>
        <div class="mb-3">
            <label>Lugar</label>
            <input type="text" name="lugar" class="form-control" value="{{ $partido->lugar }}" required>
        </div>
        <div class="mb-3">
            <label>Estado</label>
            <select name="estado" class="form-control">
                <option value="programado" {{ $partido->estado == 'programado' ? 'selected' : '' }}>Programado</option>
                <option value="jugado" {{ $partido->estado == 'jugado' ? 'selected' : '' }}>Jugado</option>
                <option value="cancelado" {{ $partido->estado == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
            </select>
        </div>
        <a href="{{ route('entrenadores.show', $partido->equipo_id) }}" class="btn btn-secondary">Cancelar</a>
        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
    </form>
</div>
@endsection