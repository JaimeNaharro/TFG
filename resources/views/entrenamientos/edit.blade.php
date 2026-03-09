@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Editar Entrenamiento</h3>
    <form action="{{ route('entrenamientos.update', $entrenamiento->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-3">
            <label>Día de la semana</label>
            <select name="dia_semana" class="form-control" required>
                @foreach(['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'] as $dia)
                    <option value="{{ $dia }}" {{ $entrenamiento->dia_semana == $dia ? 'selected' : '' }}>{{ $dia }}</option>
                @endforeach
            </select>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Hora Inicio</label>
                <input type="time" name="hora_inicio" class="form-control" value="{{ $entrenamiento->hora_inicio }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Hora Fin</label>
                <input type="time" name="hora_fin" class="form-control" value="{{ $entrenamiento->hora_fin }}" required>
            </div>
        </div>
        <div class="mb-3">
            <label>Lugar</label>
            <input type="text" name="lugar" class="form-control" value="{{ $entrenamiento->lugar }}" required>
        </div>
        <a href="{{ route('entrenadores.show', $equipo->id) }}" class="btn btn-secondary">Cancelar</a>
        <button type="submit" class="btn btn-primary">Actualizar</button>
    </form>
</div>
@endsection