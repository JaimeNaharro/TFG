@extends('layouts.app')

@section('content')
{{-- resources/views/jugadores/index.blade.php --}}
<a href="{{ route('login') }}">Cerrar sesión</a>
<h1>Bienvenido {{ $jugador->usuario->name }}</h1>
<p>Posición: {{ $jugador->posicion }}</p>
<p>Dorsal: {{ $jugador->dorsal }}</p>
<p>Estado: {{ $jugador->estado }}</p>

<h2>Estadísticas</h2>
<table class="table">
    <thead>
        <tr>
            <th>Partidos</th>
            <th>Goles</th>
            <th>Asistencias</th>
            <th>Minutos</th>
            <th>Tarjetas Amarillas</th>
            <th>Tarjetas Rojas</th>
        </tr>
    </thead>
    <tbody>
        @if($jugador->estadisticas && $jugador->estadisticas->count())
            @foreach($jugador->estadisticas as $estadistica)
            <tr>
                <td>{{ $estadistica->partidos_jugados }}</td>
                <td>{{ $estadistica->goles }}</td>
                <td>{{ $estadistica->asistencias }}</td>
                <td>{{ $estadistica->minutos_jugados }}</td>
                <td>{{ $estadistica->tarjetas_amarillas }}</td>
                <td>{{ $estadistica->tarjetas_rojas }}</td>
            </tr>
            @endforeach
        @else
            <p>No hay estadísticas registradas.</p>
        @endif
    </tbody>
</table>

<h2>Confirmar Asistencia</h2>
<form action="{{ route('asistencias.confirmar', $jugador->id) }}" method="POST">
    @csrf
    <select name="asistencia" class="form-select w-25 mb-2">
        <option value="1">Asistiré</option>
        <option value="0">No asistiré</option>
    </select>
    <button type="submit" class="btn btn-primary">Confirmar</button>
</form>
@endsection