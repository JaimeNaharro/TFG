@extends('layouts.app')

@section('content')
<h1>Convocatorias Partido: {{ $partido->rival }} ({{ $partido->fecha }})</h1>

<table class="table">
    <thead>
        <tr>
            <th>Jugador</th>
            <th>Confirmado</th>
            <th>Asistió</th>
            <th>Titular</th>
            <th>Minutos Jugados</th>
            <th>Goles</th>
            <th>Asistencias</th>
            <th>Tarjetas Amarillas</th>
            <th>Tarjetas Rojas</th>
        </tr>
    </thead>
    <tbody>
        @foreach($convocatorias as $c)
        <tr>
            <td>{{ $c->jugador->usuario->nombre }}</td>
            <td>{{ $c->confirmado ? 'Sí' : 'No' }}</td>
            <td>{{ $c->asistio ? 'Sí' : 'No' }}</td>
            <td>{{ $c->titular ? 'Sí' : 'No' }}</td>
            <td>{{ $c->minutos_jugados }}</td>
            <td>{{ $c->goles }}</td>
            <td>{{ $c->asistencias }}</td>
            <td>{{ $c->tarjetas_amarillas }}</td>
            <td>{{ $c->tarjetas_rojas }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection