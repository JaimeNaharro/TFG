@extends('layouts.app')

@section('content')
<div class="container">

    @if(session('success'))
        <div class="alert alert-success shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Control de Pagos</h1>
        {{--BOTÓN PAGO GLOBAL--}}
        <button type="button" class="btn btn-dark shadow-sm" onclick="abrirModalGlobal()">Generar Pago para Todos</button>
    </div>

    {{--TARJETAS DE LOS PAGOS--}}
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white shadow-sm border-0">
                <div class="card-body text-center">
                    <h6 class="text-white-50">Total Previsto</h6>
                    <h3>{{ number_format($pagos->sum('importe'), 2) }} €</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white shadow-sm border-0">
                <div class="card-body text-center">
                    <h6 class="text-white-50">Total Recaudado</h6>
                    <h3>{{ number_format($pagos->where('estado', 'pagado')->sum('importe'), 2) }} €</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-danger text-white shadow-sm border-0">
                <div class="card-body text-center">
                    <h6 class="text-white-50">Pendiente de Cobro</h6>
                    <h3>{{ number_format($pagos->where('estado', 'no_pagado')->sum('importe'), 2) }} €</h3>
                </div>
            </div>
        </div>
    </div>

    {{--BUSCADOR--}}
    <div class="card mb-4 shadow-sm border-0">
        <div class="card-body bg-light">
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label fw-bold">Buscar por Jugador o Equipo</label>
                    <input type="text" id="buscadorRealTime" class="form-control" placeholder="Escribe para buscar...">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Filtrar por Estado</label>
                    <select id="filtroEstadoRealTime" class="form-select">
                        <option value="">Todos los estados</option>
                        <option value="pagado">Pagados</option>
                        <option value="No pagado">No Pagados</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    {{--TABLA--}}
    <div class="card shadow-sm border-0">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Jugador</th>
                    <th>Equipo</th>
                    <th>Importe Total</th>
                    <th class="text-success">Pagado</th>
                    <th class="text-danger">Pendiente</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="bodyPagos">
                @foreach($pagos->groupBy('jugador_id') as $jugadorId => $pagosJugador)
                @php 
                    $primerPago = $pagosJugador->first(); 
                    $totalImporte = $pagosJugador->sum('importe');
                    $totalPagado = $pagosJugador->where('estado', 'pagado')->sum('importe');
                    $totalPendiente = $pagosJugador->where('estado', 'no_pagado')->sum('importe');
                    $todoPagado = $totalPendiente <= 0;
                @endphp
                <tr>
                    <td>
                        <strong>{{ $primerPago->jugador->usuario->name }}</strong>
                    </td>
                    <td>
                        <small class="text-muted">{{ $primerPago->jugador->equipo->nombre ?? 'Sin equipo' }}</small>
                    </td>
                    <td>
                        <span class="text-muted">{{ number_format($totalImporte, 2) }} €</span>
                    </td>
                    <td>
                        <strong class="text-success">{{ number_format($totalPagado, 2) }} €</strong>
                    </td>
                    <td>
                        <strong class="text-danger">{{ number_format($totalPendiente, 2) }} €</strong>
                    </td>
                    <td>
                        {{--SI ESTA PAGADO--}}
                        @if($todoPagado)
                            <span class="badge bg-success-subtle text-success border border-success-subtle">Pagado</span>
                        @else
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle">No pagado</span>
                        @endif
                    </td>

                    <td class="text-end">
                        <div class="d-flex justify-content-end gap-2">
                            {{-- BOTÓN MOTIVOS --}}
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="verHistorial({{ $jugadorId }}, '{{ $primerPago->jugador->usuario->name }}')">
                                Motivos
                            </button>
                            {{--BOTÓN PARA GENERAR CARGO--}}
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="abrirModalCargo({{ $jugadorId }}, '{{ $primerPago->jugador->usuario->name }}')">
                                Cargo
                            </button>
                            {{--SI NO ESTÁ PAGADO ENSEÑA LOS BOTONES--}}
                            @if(!$todoPagado)
                                {{--BOTÓN PARA PAGAR UNA CANTIDAD EXACTA--}}
                                <button type="button" class="btn btn-sm btn-outline-info" onclick="abrirModalAbono({{ $jugadorId }}, '{{ $primerPago->jugador->usuario->name }}', {{ $totalPendiente }})">Pagar Cantidad</button>
                                <form action="{{ route('admin.pagos.pagarTodo', $jugadorId) }}" method="POST" style="display:inline;">
                                    @csrf
                                    {{--BOTÓN PAGAR TODO--}}
                                    <button type="submit" class="btn btn-sm btn-success px-3 shadow-sm" onclick="return confirm('¿Marcar toda la deuda como pagada?')">Pagar Todo</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{--MODAL PAGO TODOS--}}
<div class="modal fade" id="modalCargoGlobal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('admin.pagos.generarGlobal') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title">Generar Pago Global</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info small">
                        Se creará un cargo para cada uno de los jugadores registrados.
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Concepto del Pago</label>
                        <input type="text" name="concepto" class="form-control" placeholder="Ej: Cuota de Marzo" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Importe (€)</label>
                        <input type="number" name="importe" step="0.01" class="form-control" placeholder="0.00" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-dark" onclick="return confirm('¿Confirmas que quieres generar este cobro para todos los jugadores?')">Crear Cargos</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- MODAL MOTIVOS PAGO --}}
<div class="modal fade" id="modalHistorial" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Motivos de pago: <span id="nombreHistorial" class="text-primary"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table table-sm table-hover">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Concepto</th>
                            <th>Importe</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody id="contenidoHistorial"></tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

{{--MODAL CARGO--}}
<div class="modal fade" id="modalCargoExtra" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="formCargoExtra" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Nuevo cargo para <span id="nombreJugadorModal" class="text-primary"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Concepto</label>
                        <input type="text" name="concepto" class="form-control" placeholder="Ej: Ropa, Licencia..." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Importe (€)</label>
                        <input type="number" name="importe" step="0.01" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Añadir al Pendiente</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{--PAGO PARCIAL--}}
<div class="modal fade" id="modalAbonoParcial" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="formAbonoParcial" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title">Registrar Abono: <span id="nombreJugadorAbono"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Deuda pendiente actual: <strong id="deudaActualTexto" class="text-danger"></strong></p>
                    <div class="mb-3">
                        <label class="form-label">Cantidad a pagar ahora (€)</label>
                        <input type="number" name="cantidad" id="inputCantidadAbono" step="0.01" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-info text-white">Confirmar Abono</button>
                </div>
            </div>
        </form>
    </div>
</div>
{{--SCRIPT --}}
<script>
    //BUSCADOR
    const inputBusqueda = document.getElementById('buscadorRealTime');
    const selectEstado = document.getElementById('filtroEstadoRealTime');
    const filasTabla = document.querySelectorAll('#bodyPagos tr');

    function ejecutarFiltros() {
        const texto = inputBusqueda.value.toLowerCase().trim();
        const estadoFiltro = selectEstado.value.toLowerCase();

        filasTabla.forEach(fila => {
            // Obtenemos el texto de toda la fila para la búsqueda general
            const contenidoFila = fila.innerText.toLowerCase();
            // Obtenemos específicamente el texto del badge de estado (columna 6, índice 5)
            const estadoFila = fila.cells[5].innerText.toLowerCase().trim();
            const coincideTexto = contenidoFila.includes(texto);
            const coincideEstado = estadoFiltro === "" || estadoFila === estadoFiltro;

            if (coincideTexto && coincideEstado) {
                fila.style.display = '';
            } else {
                fila.style.display = 'none';
            }
        });
    }
    //FILTRAR EN TIEMPO REAL
    inputBusqueda.addEventListener('input', ejecutarFiltros);
    selectEstado.addEventListener('change', ejecutarFiltros);

    //FUNCIONES DE MODALES
    function abrirModalCargo(jugadorId, nombre) {
        const form = document.getElementById('formCargoExtra');
        document.getElementById('nombreJugadorModal').innerText = nombre;
        form.action = `/admin/pagos/extra/${jugadorId}`;
        new bootstrap.Modal(document.getElementById('modalCargoExtra')).show();
    }

    function abrirModalAbono(jugadorId, nombre, deuda) {
        const form = document.getElementById('formAbonoParcial');
        document.getElementById('nombreJugadorAbono').innerText = nombre;
        document.getElementById('deudaActualTexto').innerText = deuda.toFixed(2) + ' €';
        document.getElementById('inputCantidadAbono').max = deuda; 
        form.action = `/admin/pagos/abonar/${jugadorId}`;
        new bootstrap.Modal(document.getElementById('modalAbonoParcial')).show();
    }

    function abrirModalGlobal() {
        new bootstrap.Modal(document.getElementById('modalCargoGlobal')).show();
    }

    function verHistorial(jugadorId, nombre) {
        document.getElementById('nombreHistorial').innerText = nombre;
        const tabla = document.getElementById('contenidoHistorial');
        tabla.innerHTML = '<tr><td colspan="4" class="text-center">Cargando...</td></tr>';
        new bootstrap.Modal(document.getElementById('modalHistorial')).show();
        fetch(`/admin/pagos/historial/${jugadorId}`)
            .then(res => res.json())
            .then(data => {
                tabla.innerHTML = '';
                if(data.length === 0) {
                    tabla.innerHTML = '<tr><td colspan="4" class="text-center">No hay registros</td></tr>';
                    return;
                }
                data.forEach(pago => {
                    const fecha = new Date(pago.created_at).toLocaleDateString();
                    const color = pago.estado === 'pagado' ? 'success' : 'danger';
                    tabla.innerHTML += `
                        <tr>
                            <td>${fecha}</td>
                            <td>${pago.concepto}</td>
                            <td>${parseFloat(pago.importe).toFixed(2)} €</td>
                            <td><span class="badge bg-${color}">${pago.estado}</span></td>
                        </tr>`;
                });
            })
            .catch(error => {
                tabla.innerHTML = '<tr><td colspan="4" class="text-center text-danger">Error al cargar datos</td></tr>';
            });
    }
</script>
@endsection