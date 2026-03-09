@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Nuevo Entrenamiento para {{ $equipo->nombre }}</h3>
    <form action="{{ route('entrenamientos.store') }}" method="POST">
        @csrf
        <input type="hidden" name="equipo_id" value="{{ $equipo->id }}">
        
        <div class="mb-3">
            <label>Día de la semana</label>
            <select name="dia_semana" class="form-control" required>
                <option value="Lunes">Lunes</option>
                <option value="Martes">Martes</option>
                <option value="Miércoles">Miércoles</option>
                <option value="Jueves">Jueves</option>
                <option value="Viernes">Viernes</option>
                <option value="Sábado">Sábado</option>
                <option value="Domingo">Domingo</option>
            </select>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Hora Inicio</label>
                <input type="time" name="hora_inicio" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Hora Fin</label>
                <input type="time" name="hora_fin" class="form-control" required>
            </div>
        </div>
        <div class="mb-3">
            <label>Lugar</label>
            <input type="text" name="lugar" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Guardar</button>
    </form>
</div>
@endsection