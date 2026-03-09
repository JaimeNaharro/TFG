@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="{{ route('partidos.index', ['mes' => $mes == 1 ? 12 : $mes - 1, 'anio' => $mes == 1 ? $anio - 1 : $anio]) }}" class="btn btn-outline-primary">Anterior</a>
        
        <h2 class="fw-bold text-capitalize">{{ \Carbon\Carbon::create($anio, $mes)->isoFormat('MMMM YYYY') }}</h2>
        
        <a href="{{ route('partidos.index', ['mes' => $mes == 12 ? 1 : $mes + 1, 'anio' => $mes == 12 ? $anio + 1 : $anio]) }}" class="btn btn-outline-primary">Siguiente</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            {{-- Días de la semana --}}
            <div class="d-grid text-center fw-bold border-bottom pb-2 mb-2" style="grid-template-columns: repeat(7, 1fr);">
                <div>Lun</div><div>Mar</div><div>Mié</div><div>Jue</div><div>Vie</div><div>Sáb</div><div>Dom</div>
            </div>

            {{-- Generación dinámica del calendario --}}
            <div class="d-grid" style="grid-template-columns: repeat(7, 1fr); gap: 5px;">
                @php
                    $startOfMonth = \Carbon\Carbon::create($anio, $mes, 1);
                    $daysInMonth = $startOfMonth->daysInMonth;
                    $startOffset = $startOfMonth->dayOfWeekIso - 1; // Ajuste para que empiece en lunes
                @endphp

                {{-- Celdas vacías iniciales --}}
                @for ($i = 0; $i < $startOffset; $i++)
                    <div class="border rounded bg-light" style="min-height: 80px;"></div>
                @endfor

                {{-- Días del mes --}}
                @for ($day = 1; $day <= $daysInMonth; $day++)
                    @php 
                        $currentDate = \Carbon\Carbon::create($anio, $mes, $day)->format('Y-m-d');
                    @endphp
                    <div class="border rounded p-1" style="min-height: 80px;">
                        <small class="text-muted">{{ $day }}</small>
                        @foreach($partidos->where('fecha', $currentDate) as $partido)
                            <a href="{{ route('partidos.show', $partido->id) }}" class="text-decoration-none">
                                <div class="badge bg-primary text-wrap w-100 mt-1 p-2 text-start" style="font-size: 0.7rem;">
                                    {{-- Rival --}}
                                    <div class="fw-bold">{{ $partido->rival }}</div>
                                    {{-- Categoría del equipo propio --}}
                                    <div class="fw-bold ">{{ $partido->equipo->categoria ?? 'Sin cat.' }}</div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>
    </div>
</div>

@endsection