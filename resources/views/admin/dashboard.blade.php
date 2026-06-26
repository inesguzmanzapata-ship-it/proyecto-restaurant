@extends('layouts.app')

@section('title', 'Dashboard — Administrador')

@section('content')

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

    {{-- Tarjeta Ventas del día --}}
    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-yellow-400">
        <p class="text-sm text-gray-500">Ventas hoy</p>
        <p class="text-3xl font-bold text-gray-800 mt-1">Bs. {{ number_format($ventasHoy, 2) }}</p>
        <p class="text-xs text-gray-400 mt-2">📅 {{ now()->format('d/m/Y') }}</p>
    </div>

    {{-- Tarjeta Pedidos del día --}}
    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-blue-400">
        <p class="text-sm text-gray-500">Pedidos hoy</p>
        <p class="text-3xl font-bold text-gray-800 mt-1">{{ $pedidosHoy }}</p>
        <p class="text-xs text-gray-400 mt-2">🛒 órdenes registradas</p>
    </div>

    {{-- Tarjeta Empleados --}}
    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-green-400">
        <p class="text-sm text-gray-500">Empleados activos</p>
        <p class="text-3xl font-bold text-gray-800 mt-1">{{ $totalEmpleados }}</p>
        <p class="text-xs text-gray-400 mt-2">👥 en el sistema</p>
    </div>

</div>

{{-- Tabla de últimas ventas --}}
<div class="bg-white rounded-xl shadow p-6">
    <h3 class="text-lg font-semibold text-gray-700 mb-4">📋 Últimas ventas del día</h3>

    <table class="w-full text-sm">
        <thead>
            <tr class="text-left text-gray-500 border-b">
                <th class="pb-2">#</th>
                <th class="pb-2">Cajero</th>
                <th class="pb-2">Total</th>
                <th class="pb-2">Hora</th>
                <th class="pb-2">Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ultimasVentas as $venta)
            <tr class="border-b hover:bg-gray-50">
                <td class="py-2">{{ $venta->id }}</td>
                <td class="py-2">{{ $venta->user->name ?? 'N/A' }}</td>
                <td class="py-2 font-semibold">Bs. {{ number_format($venta->total, 2) }}</td>
                <td class="py-2">{{ $venta->created_at->format('H:i') }}</td>
                <td class="py-2">
                    <span class="px-2 py-1 rounded-full text-xs bg-green-100 text-green-700">
                        Completada
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="py-6 text-center text-gray-400">
                    No hay ventas registradas hoy
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection