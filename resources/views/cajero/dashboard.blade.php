@extends('layouts.app')

@section('title', 'Panel del Cajero')

@section('content')

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

    {{-- Nueva Venta --}}
    <a href="{{ route('cajero.orders.create') }}"
    class="bg-white rounded-xl flex flex-col items-center justify-center gap-3 hover:shadow-lg transition"
    style="border:2px solid #1a6b3c; padding:24px 32px; width:200px; margin:0 auto;">
        <span class="text-4xl">🛒</span>
        <span class="text-base font-bold" style="color:#1a6b3c;">Nueva Venta</span>
        <span class="text-xs text-gray-400">Registrar pedido</span>
    </a>

    {{-- Historial --}}
    <a href="{{ route('cajero.orders.index') }}"
    class="bg-white rounded-xl flex flex-col items-center justify-center gap-3 hover:shadow-lg transition"
    style="border:2px solid #c0392b; padding:24px 32px; width:200px; margin:0 auto;">
        <span class="text-4xl">📋</span>
        <span class="text-base font-bold" style="color:#c0392b;">Historial</span>
        <span class="text-xs text-gray-400">Ver ventas del día</span>
    </a>

</div>

{{-- Resumen del día --}}
<div class="bg-white rounded-xl p-6" style="border:0.5px solid #e8e0d0;">
    <h3 class="font-semibold mb-4" style="color:#1a0a00;">📊 Tu resumen de hoy</h3>
    <div class="grid grid-cols-2 gap-4">
        <div class="rounded-lg p-4" style="background:#f5f0e8;">
            <p class="text-sm text-gray-500">Ventas realizadas</p>
            <p class="text-2xl font-bold" style="color:#1a0a00;">{{ $ventasHoy }}</p>
        </div>
        <div class="rounded-lg p-4" style="background:#f5f0e8;">
            <p class="text-sm text-gray-500">Total cobrado</p>
            <p class="text-2xl font-bold" style="color:#1a0a00;">Bs. {{ number_format($totalHoy, 2) }}</p>
        </div>
    </div>
</div>

@endsection
