<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cobro — Tropical Grill</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
</head>
<body style="background:#f5f0e8; min-height:100vh; display:flex; align-items:center; justify-content:center; padding:20px;">

<div style="width:100%; max-width:420px;">

    {{-- Header --}}
    <div style="text-align:center; margin-bottom:20px;">
        <img src="{{ asset('images/logo.webp') }}" alt="Tropical Grill"
             style="width:60px; height:60px; object-fit:cover; border-radius:50; margin:0 auto 8px;">
        <h2 style="font-size:18px; font-weight:700; color:#1a0a00;">Cobro de Venta</h2>
        <p style="font-size:24px; font-weight:700; color:#c0392b; margin:4px 0 0;">
            Total: Bs. {{ number_format($total, 2) }}
        </p>
    </div>

    <div style="background:#fff; border-radius:16px; padding:24px; border:0.5px solid #e8e0d0;">

        {{-- Métodos de pago --}}
        <p style="font-size:12px; font-weight:600; color:#7a4a2a; text-transform:uppercase; letter-spacing:1px; margin-bottom:12px;">
            Métodos de pago
        </p>

        {{-- Efectivo --}}
        <div style="border:1px solid #e8e0d0; border-radius:10px; padding:14px; margin-bottom:10px;">
            <div style="display:flex; align-items:center; gap:8px; margin-bottom:10px;">
                <input type="checkbox" id="check-efectivo" onchange="toggleMetodo('efectivo')"
                       style="accent-color:#c0392b; width:16px; height:16px;">
                <label for="check-efectivo" style="font-size:14px; font-weight:600; color:#1a0a00; cursor:pointer;">
                    💵 Efectivo
                </label>
            </div>
            <div id="panel-efectivo" style="display:none;">
                <label style="font-size:12px; color:#888; display:block; margin-bottom:4px;">Monto en efectivo (Bs.)</label>
                <input type="number" id="monto-efectivo" step="0.01" min="0" placeholder="0.00"
                       oninput="calcularCambio()"
                       style="width:100%; padding:8px 12px; border-radius:8px; border:1px solid #e8e0d0; font-size:14px; outline:none; box-sizing:border-box;">
                <div id="cambio-panel" style="display:none; margin-top:8px; padding:8px; background:#e8f5e9; border-radius:8px;">
                    <p style="font-size:13px; color:#1a6b3c; margin:0;">
                        Cambio: <strong>Bs. <span id="cambio-val">0.00</span></strong>
                    </p>
                </div>
            </div>
        </div>

        {{-- Yape --}}
        <div style="border:1px solid #e8e0d0; border-radius:10px; padding:14px; margin-bottom:10px;">
            <div style="display:flex; align-items:center; gap:8px; margin-bottom:10px;">
                <input type="checkbox" id="check-yape" onchange="toggleMetodo('yape')"
                       style="accent-color:#c0392b; width:16px; height:16px;">
                <label for="check-yape" style="font-size:14px; font-weight:600; color:#1a0a00; cursor:pointer;">
                    📱  QR
                </label>
            </div>
            <div id="panel-yape" style="display:none;">
                <label style="font-size:12px; color:#888; display:block; margin-bottom:4px;">Monto por Yape (Bs.)</label>
                <input type="number" id="monto-yape" step="0.01" min="0" placeholder="0.00"
                       oninput="generarQR()"
                       style="width:100%; padding:8px 12px; border-radius:8px; border:1px solid #e8e0d0; font-size:14px; outline:none; box-sizing:border-box;">
               <div id="qr-panel" style="display:none; text-align:center; margin-top:12px;">
                    @php
                        $qrCobro = collect(['png','jpg','jpeg'])->map(fn($e) => 'images/qr-yape.'.$e)->first(fn($p) => file_exists(public_path($p)));
                    @endphp
                    @if($qrCobro)
                        <button type="button" onclick="abrirQR()"
                                style="width:100%; padding:8px; border-radius:8px; font-size:12px; font-weight:600;
                                    background:#6a0dad; color:#fff; border:none; cursor:pointer;">
                            📄 Generar QR para imprimir
                        </button>
                        <p style="font-size:11px; color:#888; margin-top:6px;">Yape: 76690877</p>
                    @else
                        <p style="font-size:12px; color:#c0392b; margin-top:6px;">
                            ⚠️ No hay QR configurado. Pide al administrador que lo suba.
                        </p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Tarjeta --}}
        <div style="border:1px solid #e8e0d0; border-radius:10px; padding:14px; margin-bottom:16px;">
            <div style="display:flex; align-items:center; gap:8px; margin-bottom:10px;">
                <input type="checkbox" id="check-tarjeta" onchange="toggleMetodo('tarjeta')"
                       style="accent-color:#c0392b; width:16px; height:16px;">
                <label for="check-tarjeta" style="font-size:14px; font-weight:600; color:#1a0a00; cursor:pointer;">
                    💳 Tarjeta
                </label>
            </div>
            <div id="panel-tarjeta" style="display:none;">
                <label style="font-size:12px; color:#888; display:block; margin-bottom:4px;">Monto por tarjeta (Bs.)</label>
                <input type="number" id="monto-tarjeta" step="0.01" min="0" placeholder="0.00"
                       style="width:100%; padding:8px 12px; border-radius:8px; border:1px solid #e8e0d0; font-size:14px; outline:none; box-sizing:border-box;">
            </div>
        </div>

        {{-- Resumen --}}
        <div style="background:#f5f0e8; border-radius:10px; padding:12px; margin-bottom:16px;">
            <div style="display:flex; justify-content:space-between; margin-bottom:4px;">
                <span style="font-size:13px; color:#888;">Total a pagar</span>
                <span style="font-size:13px; font-weight:700; color:#1a0a00;">Bs. {{ number_format($total, 2) }}</span>
            </div>
            <div style="display:flex; justify-content:space-between;">
                <span style="font-size:13px; color:#888;">Total ingresado</span>
                <span style="font-size:13px; font-weight:700;" id="total-ingresado" style="color:#1a6b3c;">Bs. 0.00</span>
            </div>
        </div>

        {{-- Formulario oculto --}}
        <form id="form-cobro" method="POST" action="{{ route('cajero.orders.store') }}">
            @csrf
            <input type="hidden" name="customer_name" value="{{ $customer_name }}">
            <input type="hidden" name="nit" value="{{ $nit ?? '' }}">
            <input type="hidden" name="cliente_id" value="{{ $cliente_id ?? '' }}">
            <input type="hidden" name="items" value="{{ $items }}">
            <input type="hidden" name="total" value="{{ $total }}">
            <input type="hidden" name="payments" id="form-payments">

            <button type="button" onclick="confirmarCobro()"
                    style="width:100%; padding:12px; border-radius:10px; font-size:14px; font-weight:700;
                           background:#c0392b; color:#fff; border:none; cursor:pointer;">
                Confirmar Cobro
            </button>
        </form>

        <a href="{{ route('cajero.orders.create') }}"
           style="display:block; text-align:center; margin-top:10px; font-size:13px; color:#c0392b; text-decoration:none;">
            ← Volver a la venta
        </a>

    </div>
</div>

<script>
const total = {{ $total }};
let qrInstance = null;

function toggleMetodo(metodo) {
    const panel = document.getElementById('panel-' + metodo);
    const check = document.getElementById('check-' + metodo);
    panel.style.display = check.checked ? 'block' : 'none';
    actualizarTotalIngresado();
}

function calcularCambio() {
    const efectivo = parseFloat(document.getElementById('monto-efectivo').value) || 0;
    const cambioPanel = document.getElementById('cambio-panel');
    const restante = getRemainingAfterOthers('efectivo');

    if (efectivo > 0) {
        const cambio = efectivo - restante;
        cambioPanel.style.display = 'block';
        document.getElementById('cambio-val').textContent = Math.max(0, cambio).toFixed(2);
    } else {
        cambioPanel.style.display = 'none';
    }
    actualizarTotalIngresado();
}

function getRemainingAfterOthers(excluir) {
    let suma = 0;
    if (excluir !== 'yape') suma += parseFloat(document.getElementById('monto-yape')?.value) || 0;
    if (excluir !== 'tarjeta') suma += parseFloat(document.getElementById('monto-tarjeta')?.value) || 0;
    return total - suma;
}

function generarQR() {
    const monto = parseFloat(document.getElementById('monto-yape').value) || 0;
    const qrPanel = document.getElementById('qr-panel');
    if (monto > 0) {
        qrPanel.style.display = 'block';
    } else {
        qrPanel.style.display = 'none';
    }
    actualizarTotalIngresado();
}

function abrirQR() {
    const monto = parseFloat(document.getElementById('monto-yape').value) || 0;
    if (monto <= 0) {
        alert('Ingresa el monto por Yape primero.');
        return;
    }

    const ventana = window.open('', '_blank', 'width=400,height=560');
    ventana.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>QR Yape - Bs. ${monto.toFixed(2)}</title>
            <style>
                * { margin:0; padding:0; box-sizing:border-box; }
                body { font-family: sans-serif; display:flex; flex-direction:column;
                       align-items:center; justify-content:center; min-height:100vh;
                       background:#fff; padding:24px; }
                h2 { color:#6a0dad; font-size:20px; margin-bottom:4px; }
                .restaurante { color:#888; font-size:13px; margin-bottom:16px; }
                .monto { font-size:36px; font-weight:700; color:#1a0a00; margin-bottom:16px; }
                .qr-box { padding:16px; border:2px solid #e8e0d0; border-radius:12px; margin-bottom:16px; }
                .qr-box img { width:220px; height:220px; object-fit:contain; display:block; }
                .numero { color:#555; font-size:13px; margin-bottom:20px; }
                .instruccion { color:#888; font-size:12px; margin-bottom:20px; text-align:center; max-width:280px; }
                button { padding:10px 32px; background:#6a0dad; color:#fff;
                         border:none; border-radius:8px; font-size:14px; font-weight:600; cursor:pointer; }
                @media print { button { display:none; } }
            </style>
        </head>
        <body>
            <h2>📱 Pago por Yape</h2>
            <p class="restaurante">Tropical Grill & Bar</p>
            <div class="monto">Bs. ${monto.toFixed(2)}</div>
            <div class="qr-box">
                <img src="{{ $qrCobro ? asset($qrCobro) : '' }}" alt="QR Yape">
            </div>
            <p class="numero">Yape: 76690877</p>
            <p class="instruccion">Escanea el QR e ingresa el monto indicado arriba</p>
            <button onclick="window.print()">🖨️ Imprimir</button>
        </body>
        </html>
    `);
    ventana.document.close();
}

function actualizarTotalIngresado() {
    const efectivo = parseFloat(document.getElementById('monto-efectivo')?.value) || 0;
    const yape    = parseFloat(document.getElementById('monto-yape')?.value) || 0;
    const tarjeta = parseFloat(document.getElementById('monto-tarjeta')?.value) || 0;
    const suma = efectivo + yape + tarjeta;
    document.getElementById('total-ingresado').textContent = 'Bs. ' + suma.toFixed(2);
    document.getElementById('total-ingresado').style.color = suma >= total ? '#1a6b3c' : '#c0392b';
}

function confirmarCobro() {
    const efectivo = parseFloat(document.getElementById('monto-efectivo')?.value) || 0;
    const yape    = parseFloat(document.getElementById('monto-yape')?.value) || 0;
    const tarjeta = parseFloat(document.getElementById('monto-tarjeta')?.value) || 0;
    const suma = efectivo + yape + tarjeta;

    if (suma < total) {
        alert(`El monto ingresado (Bs. ${suma.toFixed(2)}) es menor al total (Bs. ${total.toFixed(2)})`);
        return;
    }

    const payments = [];
    if (efectivo > 0) payments.push({ metodo: 'efectivo', monto: efectivo, cambio: Math.max(0, efectivo - (total - yape - tarjeta)) });
    if (yape > 0)    payments.push({ metodo: 'yape', monto: yape });
    if (tarjeta > 0) payments.push({ metodo: 'tarjeta', monto: tarjeta });

    document.getElementById('form-payments').value = JSON.stringify(payments);
    document.getElementById('form-cobro').submit();
}
</script>

</body>
</html>