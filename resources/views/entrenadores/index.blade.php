@extends('layouts.app')

@section('content')
<h1>Mis Equipos</h1>
@foreach($equipos as $equipo)
    <div class="card mb-3">
        <div class="card-body">
            <h3>{{ $equipo->nombre }}</h3>
            <p>Categoría: {{ $equipo->categoria }}</p>
            <a href="{{ route('entrenadores.show', $equipo->id) }}" class="btn btn-primary">
                Gestionar Equipo
            </a>
        </div>
    </div>
@endforeach
@endsection