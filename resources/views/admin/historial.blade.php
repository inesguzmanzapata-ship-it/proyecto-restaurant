@extends('layouts.app')

@section('content')
<div class="p-6" style="background:#f5f0dc; min-height:100vh;">

    {{-- Encabezado --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">📋 Historial de Ventas</h1>
        <p class="text-sm text-gray-500">Consulta todas las ventas por rango de fechas</p>
    </div>

    {{-- Filtros --}}
    <form method="GET" action="{{ route('admin.historial') }}"
          class="bg-white rounded-xl shadow p-4 flex flex-wrap gap-4 items-end mb-6">
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Desde</label>
            <input type="date" name="desde" value="{{ $desde }}"
                   class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Hasta</label>
            <input type="date" name="hasta" value="{{ $hasta }}"
                   class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
        </div>
        <button type="submit"
                style="background:#c0392b;"
                class="text-white px-5 py-2 rounded-lg text-sm font-semibold hover:opacity-90 transition">
            🔍 Filtrar
        </button>
        <a href="{{ route('admin.historial') }}"
           class="text-sm text-gray-500 underline self-center">Limpiar</a>
    </form>

    {{-- Resumen --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow p-4">
            <p class="text-xs text-gray-500 mb-1">Total cobrado en el período</p>
            <p class="text-2xl font-bold" style="color:#c0392b;">Bs. {{ number_format($totalPeriodo, 2) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow p-4">
            <p class="text-xs text-gray-500 mb-1">Órdenes encontradas</p>
            <p class="text-2xl font-bold text-gray-800">{{ $totalOrdenes }}</p>
        </div>
    </div>

    {{-- Tabla --}}
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead style="background:#1a0a00; color:white;">
                <tr>
                    <th class="px-4 py-3 text-left">#</th>
                    <th class="px-4 py-3 text-left">Cajero</th>
                    <th class="px-4 py-3 text-left">Cliente</th>
                    <th class="px-4 py-3 text-left">Total</th>
                    <th class="px-4 py-3 text-left">Fecha</th>
                    <th class="px-4 py-3 text-left">Hora</th>
                    <th class="px-4 py-3 text-left">Estado</th>
                    <th class="px-4 py-3 text-left">Pago</th>
                    <th class="px-4 py-3 text-left">Recibo</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ventas as $orden)
                <tr class="border-t hover:bg-red-50/40 transition">
                    <td class="px-4 py-3 text-gray-500">{{ $orden->id }}</td>
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $orden->user->name ?? '—' }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $orden->customer_name ?? '—' }}</td>
                    <td class="px-4 py-3 font-bold" style="color:#c0392b;">
                        Bs. {{ number_format($orden->total, 2) }}
                    </td>
                    <td class="px-4 py-3 text-gray-600">{{ $orden->created_at->format('d/m/Y') }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $orden->created_at->format('H:i') }}</td>
                    <td class="px-4 py-3">
                        @if($orden->status === 'cobrado')
                            <span class="px-2 py-1 rounded-full text-xs font-semibold"
                                  style="background:#d4edda; color:#155724;">Cobrado</span>
                        @elseif($orden->status === 'pendiente')
                            <span class="px-2 py-1 rounded-full text-xs font-semibold"
                                  style="background:#fff3cd; color:#856404;">Pendiente</span>
                        @elseif($orden->status === 'anulado')
                            <span class="px-2 py-1 rounded-full text-xs font-semibold"
                                  style="background:#f8d7da; color:#721c24;">Anulado</span>
                        @else
                            <span class="px-2 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">
                                {{ ucfirst($orden->status) }}
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        @if($orden->payments)
                            @foreach($orden->payments as $pago)
                                <span class="inline-block text-xs px-2 py-1 rounded-full font-semibold mb-1"
                                    style="background:#f5f0dc; color:#1a0a00;">
                                    {{ $pago['metodo'] === 'yape' ? 'QR' : ucfirst($pago['metodo']) }}: Bs. {{ number_format($pago['monto'], 2) }}
                                </span>
                            @endforeach
                        @else
                            <span class="text-gray-400 text-xs">—</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <a href="{{ route('cajero.orders.recibo', $orden->id) }}"
                           target="_blank"
                           class="text-xs font-semibold underline"
                           style="color:#c0392b;">Ver</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-4 py-8 text-center text-gray-400">
                        No hay ventas en este período.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Paginación --}}
        @if($ventas->hasPages())
        <div class="px-4 py-3 border-t">
            {{ $ventas->appends(request()->query())->links() }}
        </div>
        @endif
    </div>

</div>
@endsection