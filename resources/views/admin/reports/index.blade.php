@extends('layouts.app')

@section('title', 'Reportes')

@section('content')

@php
    $coloresBarra = ['#c0392b','#2e7d32','#1a0a00','#e74c3c','#388e3c','#8b0000'];
    $coloresDonut = ['#c0392b','#2e7d32','#e74c3c','#388e3c','#8b0000','#1a5276'];
@endphp

<div class="p-6 space-y-6">

    {{-- Encabezado + filtros --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Reportes</h1>
            <p class="text-sm text-gray-500">Análisis de ventas del restaurante</p>
        </div>
        <form method="GET" action="{{ route('admin.reports') }}"
              class="flex flex-wrap items-end gap-2">
            <div>
                <label class="block text-xs text-gray-500 mb-1">Desde</label>
                <input type="date" name="desde" value="{{ $desde }}"
                       class="rounded-lg border-gray-300 text-sm focus:ring-red-400 focus:border-red-400">
            </div>
            <div>
                <label class="block text-xs text-gray-500 mb-1">Hasta</label>
                <input type="date" name="hasta" value="{{ $hasta }}"
                       class="rounded-lg border-gray-300 text-sm focus:ring-red-400 focus:border-red-400">
            </div>
            <button type="submit"
                    class="px-4 py-2 rounded-lg text-white text-sm font-semibold"
                    style="background:#c0392b;">
                Filtrar
            </button>
            <a href="{{ route('admin.reports') }}"
               class="px-4 py-2 rounded-lg border border-gray-300 text-sm text-gray-600 hover:bg-gray-50">
                Limpiar
            </a>
        </form>
    </div>

    {{-- Tarjetas resumen --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <p class="text-xs text-gray-400 uppercase tracking-wide mb-2">Total vendido</p>
            <p class="text-3xl font-bold" style="color:#c0392b;">Bs. {{ number_format($totalVentas, 2) }}</p>
            <p class="text-xs text-gray-400 mt-1">en el período</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <p class="text-xs text-gray-400 uppercase tracking-wide mb-2">Órdenes cobradas</p>
            <p class="text-3xl font-bold" style="color:#2e7d32;">{{ $cantidadOrdenes }}</p>
            <p class="text-xs text-gray-400 mt-1">ventas completadas</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <p class="text-xs text-gray-400 uppercase tracking-wide mb-2">Ticket promedio</p>
            <p class="text-3xl font-bold text-gray-700">Bs. {{ number_format($ticketPromedio, 2) }}</p>
            <p class="text-xs text-gray-400 mt-1">por orden</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <p class="text-xs text-gray-400 uppercase tracking-wide mb-2">Anuladas</p>
            <p class="text-3xl font-bold" style="color:#e74c3c;">{{ $ordenesAnuladas }}</p>
            <p class="text-xs text-gray-400 mt-1">en el período</p>
        </div>
    </div>

    {{-- Gráfica 1: Ventas por día --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <button onclick="toggleGrafica('grafica1', 'icono1')"
                class="w-full flex items-center justify-between px-5 py-4 text-left hover:bg-gray-50 transition">
            <div class="flex items-center gap-3">
                <div class="w-3 h-3 rounded-full" style="background:#c0392b;"></div>
                <span class="font-semibold text-gray-700">Ventas por día</span>
                <span class="text-xs text-gray-400">— toca para ver la gráfica</span>
            </div>
            <svg id="icono1" class="w-5 h-5 text-gray-400 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </button>
        <div id="grafica1" class="hidden px-5 pb-5">
            <canvas id="chartLinea" height="120"></canvas>
        </div>
    </div>

    {{-- Gráfica 2: Productos más vendidos --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <button onclick="toggleGrafica('grafica2', 'icono2')"
                class="w-full flex items-center justify-between px-5 py-4 text-left hover:bg-gray-50 transition">
            <div class="flex items-center gap-3">
                <div class="w-3 h-3 rounded-full" style="background:#2e7d32;"></div>
                <span class="font-semibold text-gray-700">Productos más vendidos</span>
                <span class="text-xs text-gray-400">— toca para ver la gráfica</span>
            </div>
            <svg id="icono2" class="w-5 h-5 text-gray-400 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </button>
        <div id="grafica2" class="hidden px-5 pb-5">
            <canvas id="chartProductos" height="120"></canvas>
            {{-- Ranking debajo --}}
            @if($productosMasVendidos->isNotEmpty())
            @php $maxCantidad = $productosMasVendidos->max('total_cantidad'); @endphp
            <div class="mt-5 space-y-3">
                @foreach($productosMasVendidos as $i => $producto)
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="font-medium text-gray-700">{{ $i+1 }}. {{ $producto->name }}</span>
                        <span class="text-gray-500">
                            {{ $producto->total_cantidad }} uds &nbsp;·&nbsp;
                            <span class="font-semibold" style="color:#c0392b;">Bs. {{ number_format($producto->total_monto, 2) }}</span>
                        </span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2.5">
                        <div class="h-2.5 rounded-full"
                             style="width:{{ $maxCantidad > 0 ? round($producto->total_cantidad / $maxCantidad * 100) : 0 }}%;
                                    background:{{ $coloresBarra[$i % count($coloresBarra)] }}">
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    {{-- Gráfica 3: Ventas por cajero --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <button onclick="toggleGrafica('grafica3', 'icono3')"
                class="w-full flex items-center justify-between px-5 py-4 text-left hover:bg-gray-50 transition">
            <div class="flex items-center gap-3">
                <div class="w-3 h-3 rounded-full" style="background:#1a0a00;"></div>
                <span class="font-semibold text-gray-700">Ventas por cajero</span>
                <span class="text-xs text-gray-400">— toca para ver la gráfica</span>
            </div>
            <svg id="icono3" class="w-5 h-5 text-gray-400 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </button>
        <div id="grafica3" class="hidden px-5 pb-5">
            @if($ventasPorCajero->isEmpty())
                <p class="text-center text-gray-400 text-sm py-8">Sin datos en el período.</p>
            @else
            <div class="flex flex-col sm:flex-row items-center gap-6 pt-2">
                <div style="width:200px;height:200px;flex-shrink:0;">
                    <canvas id="chartDonut"></canvas>
                </div>
                <div class="flex-1 w-full space-y-3">
                    @foreach($ventasPorCajero as $i => $cajero)
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="font-medium text-gray-700">{{ $cajero->name }}</span>
                            <span class="text-gray-500">
                                {{ $cajero->cantidad }} órdenes &nbsp;·&nbsp;
                                <span class="font-semibold" style="color:#c0392b;">Bs. {{ number_format($cajero->total, 2) }}</span>
                            </span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-2.5">
                            <div class="h-2.5 rounded-full"
                                 style="width:{{ $ventasPorCajero->sum('total') > 0 ? round($cajero->total / $ventasPorCajero->sum('total') * 100) : 0 }}%;
                                        background:{{ $coloresDonut[$i % count($coloresDonut)] }}">
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>

    {{-- Gráfica 4: Ventas mensuales --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <button onclick="toggleGrafica('grafica4', 'icono4')"
                class="w-full flex items-center justify-between px-5 py-4 text-left hover:bg-gray-50 transition">
            <div class="flex items-center gap-3">
                <div class="w-3 h-3 rounded-full" style="background:#e74c3c;"></div>
                <span class="font-semibold text-gray-700">Ventas mensuales {{ now()->year }}</span>
                <span class="text-xs text-gray-400">— toca para ver la gráfica</span>
            </div>
            <svg id="icono4" class="w-5 h-5 text-gray-400 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </button>
        <div id="grafica4" class="hidden px-5 pb-5">
            <canvas id="chartMensual" height="120"></canvas>
        </div>
    </div>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
const rojo   = '#c0392b';
const verde  = '#2e7d32';
const cafe   = '#1a0a00';
const rojoCl = 'rgba(192,57,43,0.15)';

let graficasInicializadas = {};

function toggleGrafica(id, iconoId) {
    const panel = document.getElementById(id);
    const icono = document.getElementById(iconoId);
    const abriendo = panel.classList.contains('hidden');

    panel.classList.toggle('hidden');
    icono.style.transform = abriendo ? 'rotate(180deg)' : 'rotate(0deg)';

    if (abriendo && !graficasInicializadas[id]) {
        graficasInicializadas[id] = true;
        inicializarGrafica(id);
    }
}

function inicializarGrafica(id) {

    if (id === 'grafica1') {
        const dias    = @json($ventasPorDia->pluck('fecha')->map(fn($f) => \Carbon\Carbon::parse($f)->format('d/m')));
        const totales = @json($ventasPorDia->pluck('total')->map(fn($v) => (float)$v));
        new Chart(document.getElementById('chartLinea'), {
            type: 'line',
            data: {
                labels: dias,
                datasets: [{
                    label: 'Total Bs.',
                    data: totales,
                    borderColor: rojo,
                    backgroundColor: rojoCl,
                    borderWidth: 2.5,
                    pointBackgroundColor: rojo,
                    pointRadius: 5,
                    fill: true,
                    tension: 0.4,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#f0ece0' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    if (id === 'grafica2') {
        const nombres    = @json($productosMasVendidos->pluck('name'));
        const cantidades = @json($productosMasVendidos->pluck('total_cantidad')->map(fn($v) => (int)$v));
        const colores    = [rojo, verde, cafe, '#e74c3c', '#388e3c', '#8b0000'];
        new Chart(document.getElementById('chartProductos'), {
            type: 'bar',
            data: {
                labels: nombres,
                datasets: [{
                    label: 'Unidades',
                    data: cantidades,
                    backgroundColor: colores,
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#f0ece0' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    if (id === 'grafica3') {
        @if($ventasPorCajero->isNotEmpty())
        const cajeros = @json($ventasPorCajero->pluck('name'));
        const totalesCajero = @json($ventasPorCajero->pluck('total')->map(fn($v) => (float)$v));
        new Chart(document.getElementById('chartDonut'), {
            type: 'doughnut',
            data: {
                labels: cajeros,
                datasets: [{
                    data: totalesCajero,
                    backgroundColor: [rojo, verde, '#e74c3c', '#388e3c', '#8b0000', '#1a5276'],
                    borderWidth: 2,
                    borderColor: '#fff',
                }]
            },
            options: {
                responsive: true,
                cutout: '65%',
                plugins: {
                    legend: { display: true, position: 'bottom' }
                }
            }
        });
        @endif
    }

    if (id === 'grafica4') {
        const mesesLabels = ['Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'];
        const mesesData = [
            @for($m = 1; $m <= 12; $m++)
                {{ isset($ventasPorMes[$m]) ? (float)$ventasPorMes[$m]->total : 0 }},
            @endfor
        ];
        const mesActual = {{ now()->month - 1 }};
        new Chart(document.getElementById('chartMensual'), {
            type: 'bar',
            data: {
                labels: mesesLabels,
                datasets: [{
                    label: 'Total Bs.',
                    data: mesesData,
                    backgroundColor: mesesData.map((v, i) => i === mesActual ? rojo : 'rgba(192,57,43,0.3)'),
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#f0ece0' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }
}
</script>

@endsection