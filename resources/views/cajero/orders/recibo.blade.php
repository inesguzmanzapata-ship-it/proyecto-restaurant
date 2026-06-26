<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recibo #{{ $order->id }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
        }
    </style>
</head>
<body style="background:#f5f0e8; min-height:100vh; display:flex; flex-direction:column; align-items:center; justify-content:center; padding:20px;">

    {{-- Botones --}}
    <div class="no-print flex gap-3 mb-6">
        <button onclick="window.print()"
                class="px-6 py-2.5 rounded-lg font-semibold text-sm"
                style="background:#c0392b; color:#fff;">
            🖨️ Imprimir Recibo
        </button>
        <a href="{{ route('cajero.orders.create') }}"
           class="px-6 py-2.5 rounded-lg font-semibold text-sm"
           style="background:#1a6b3c; color:#fff;">
            🛒 Nueva Venta
        </a>
        <a href="{{ route('cajero.orders.index') }}"
           class="px-6 py-2.5 rounded-lg font-semibold text-sm"
           style="background:#f5f0e8; color:#1a0a00; border:1px solid #e8e0d0;">
            📋 Historial
        </a>
    </div>

    {{-- Recibo --}}
    <div style="background:#fff; width:100%; max-width:340px; border-radius:12px; padding:24px;
                border:0.5px solid #e8e0d0; box-shadow:0 4px 20px rgba(0,0,0,0.08);">

        {{-- Encabezado --}}
        
        <div style="text-align:center; margin-bottom:16px; padding-bottom:16px; border-bottom:1px dashed #e8e0d0;">
            <h2 style="font-size:16px; font-weight:700; color:#1a0a00; margin:0;">Tropical Grill & Bar</h2>
        </div>

        {{-- Info de la orden --}}
        <div style="margin-bottom:16px; padding-bottom:16px; border-bottom:1px dashed #e8e0d0;">
            <div style="display:flex; justify-content:space-between; margin-bottom:4px;">
                <span style="font-size:12px; color:#888;">Recibo N°</span>
                <span style="font-size:12px; font-weight:700; color:#1a0a00;">#{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</span>
            </div>
            <div style="display:flex; justify-content:space-between; margin-bottom:4px;">
                <span style="font-size:12px; color:#888;">Fecha</span>
                <span style="font-size:12px; color:#1a0a00;">{{ $order->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <div style="display:flex; justify-content:space-between; margin-bottom:4px;">
                <span style="font-size:12px; color:#888;">Cliente</span>
                <span style="font-size:12px; color:#1a0a00;">{{ $order->customer_name ?? 'Cliente' }}</span>
            </div>
           @if(session('nit_cliente'))
            <div style="display:flex; justify-content:space-between; margin-bottom:4px;">
                <span style="font-size:12px; color:#888;">NIT</span>
                <span style="font-size:12px; color:#1a0a00;">{{ session('nit_cliente') }}</span>
            </div>
            @endif
            <div style="display:flex; justify-content:space-between;">
                <span style="font-size:12px; color:#888;">Cajero</span>
                <span style="font-size:12px; color:#1a0a00;">{{ $order->user->name ?? 'N/A' }}</span>
            </div>
        </div>

        {{-- Productos --}}
        <div style="margin-bottom:16px; padding-bottom:16px; border-bottom:1px dashed #e8e0d0;">
            <p style="font-size:11px; font-weight:600; color:#888; text-transform:uppercase; letter-spacing:1px; margin-bottom:8px;">
                Detalle
            </p>
            @foreach($order->items as $item)
            <div style="display:flex; justify-content:space-between; margin-bottom:6px;">
                <div>
                    <p style="font-size:13px; color:#1a0a00; margin:0;">{{ $item->product->name ?? 'Producto' }}</p>
                    <p style="font-size:11px; color:#888; margin:0;">{{ $item->quantity }} x Bs. {{ number_format($item->price, 2) }}</p>
                </div>
                <span style="font-size:13px; font-weight:600; color:#1a0a00;">
                    Bs. {{ number_format($item->quantity * $item->price, 2) }}
                </span>
            </div>
            @endforeach
        </div>

        {{-- Total --}}
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
            <span style="font-size:15px; font-weight:700; color:#1a0a00;">TOTAL</span>
            <span style="font-size:20px; font-weight:700; color:#c0392b;">Bs. {{ number_format($order->total, 2) }}</span>
        </div>

        {{-- Pagos --}}
        @if($order->payments)
        <div style="margin-bottom:16px; padding-bottom:16px; border-bottom:1px dashed #e8e0d0;">
            <p style="font-size:11px; font-weight:600; color:#888; text-transform:uppercase; letter-spacing:1px; margin-bottom:8px;">
                Pago
            </p>
            @foreach($order->payments as $pago)
            <div style="display:flex; justify-content:space-between; margin-bottom:4px;">
                <span style="font-size:12px; color:#888;">{{ $pago['metodo'] === 'yape' ? 'QR' : ucfirst($pago['metodo']) }}</span>
                <span style="font-size:12px; color:#1a0a00; font-weight:600;">Bs. {{ number_format($pago['monto'], 2) }}</span>
            </div>
            @if(isset($pago['cambio']) && $pago['cambio'] > 0)
            <div style="display:flex; justify-content:space-between; margin-bottom:4px;">
                <span style="font-size:12px; color:#888;">Cambio</span>
                <span style="font-size:12px; font-weight:700; color:#2e7d32;">Bs. {{ number_format($pago['cambio'], 2) }}</span>
            </div>
            @endif
            @endforeach
        </div>
        @endif

        {{-- Pie --}}
        <div style="text-align:center; padding-top:16px; border-top:1px dashed #e8e0d0;">
            <p style="font-size:12px; color:#888; margin:0;">¡Gracias por su visita!</p>
        </div>

    </div>

</body>
</html>