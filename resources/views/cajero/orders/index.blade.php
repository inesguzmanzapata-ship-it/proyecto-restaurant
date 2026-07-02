@extends('layouts.app')

@section('title', 'Historial de Hoy')

@section('content')
<div class="p-6 space-y-5">

    {{-- Encabezado --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Historial de hoy</h1>
            <p class="text-sm text-gray-500">{{ now()->format('d/m/Y') }} — tus ventas del día</p>
        </div>
        <a href="{{ route('cajero.orders.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-white text-sm font-semibold transition"
           style="background:#c0392b;">
            + Nueva Venta
        </a>
    </div>

    {{-- Resumen --}}
    <div class="grid grid-cols-2 gap-4">
        <div class="bg-white rounded-xl border border-gray-200 p-4 text-center shadow-sm">
            <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Ventas realizadas</p>
            <p class="text-3xl font-bold" style="color:#c0392b;">{{ $orders->count() }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4 text-center shadow-sm">
            <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Total cobrado</p>
            <p class="text-3xl font-bold" style="color:#2e7d32;">
                Bs. {{ number_format($orders->where('status','cobrado')->sum('total'), 2) }}
            </p>
        </div>
    </div>

    {{-- Tabla --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        @if($orders->isEmpty())
            <div class="text-center py-16 text-gray-400">
                <p class="text-4xl mb-3">🧾</p>
                <p class="text-sm">No hay ventas registradas hoy.</p>
                <a href="{{ route('cajero.orders.create') }}"
                   class="mt-3 inline-block text-sm font-medium"
                   style="color:#c0392b;">
                    Registrar primera venta
                </a>
            </div>
        @else
            <table class="min-w-full divide-y divide-gray-100 text-sm">
                <thead style="background:#f5f0dc;">
                    <tr class="text-xs text-gray-500 uppercase tracking-wide">
                        <th class="px-4 py-3 text-left">#</th>
                        <th class="px-4 py-3 text-left">Cliente</th>
                        <th class="px-4 py-3 text-left">NIT</th>
                        <th class="px-4 py-3 text-left">Hora</th>
                        <th class="px-4 py-3 text-center">Ítems</th>
                        <th class="px-4 py-3 text-right">Total</th>
                        <th class="px-4 py-3 text-center">Estado</th>
                        <th class="px-4 py-3 text-left">Pago</th>
                        <th class="px-4 py-3 text-center">Recibo</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($orders as $i => $order)
                    <tr class="hover:bg-red-50/40 transition align-top">
                        <td class="px-4 py-3 font-mono text-gray-400 text-xs">{{ $i + 1 }}</td>
                        <td class="px-4 py-3 font-medium text-gray-700">
                            {{ $order->customer_name ?? 'Cliente' }}
                        </td>
                        <td class="px-4 py-3 text-gray-500">
                            {{ $order->nit ?? '—' }}
                        </td>

                        <td class="px-4 py-3 text-gray-500">
                            {{ $order->created_at->format('H:i') }}
                        </td>
                        <td class="px-4 py-3 text-center text-gray-600">
                            {{ $order->items->count() }}
                        </td>
                        <td class="px-4 py-3 text-right font-semibold" style="color:#c0392b;">
                            Bs. {{ number_format($order->total, 2) }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($order->status === 'cobrado')
                                <span class="text-xs font-semibold px-2 py-1 rounded-full"
                                    style="background:#d4edda; color:#155724;">
                                    Cobrado
                                </span>
                            @elseif($order->status === 'anulado')
                                <span class="text-xs font-semibold px-2 py-1 rounded-full"
                                    style="background:#f8d7da; color:#721c24;">
                                    Anulado
                                </span>
                            @else
                                <span class="text-xs font-semibold px-2 py-1 rounded-full"
                                    style="background:#fff3cd; color:#856404;">
                                    Pendiente
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if($order->payments)
                                @foreach($order->payments as $pago)
                                    <span class="inline-block text-xs px-2 py-1 rounded-full font-semibold mb-1"
                                        style="background:#f5f0dc; color:#1a0a00;">
                                        {{ $pago['metodo'] === 'yape' ? 'QR' : ucfirst($pago['metodo']) }}: Bs. {{ number_format($pago['monto'], 2) }}
                                    </span>
                                @endforeach
                            @else
                                <span class="text-gray-400 text-xs">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            <a href="{{ route('cajero.orders.recibo', $order) }}"
                            class="text-sm font-medium transition"
                            style="color:#c0392b;">
                                Ver
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

</div>
@endsection