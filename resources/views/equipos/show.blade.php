<table class="table">
    <thead>
        <tr>
            <th>Rival</th>
            <th>Fecha</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($equipo->partidos as $partido)
        <tr>
            <td>{{ $partido->rival }}</td>
            <td>{{ $partido->fecha }}</td>
            <td>
                <a href="{{ route('partidos.show', $partido->id) }}" class="btn btn-sm btn-outline-primary">
                    Gestionar Partido
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>