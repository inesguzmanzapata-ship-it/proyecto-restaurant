@extends('layouts.app')

@section('title', 'Nueva Venta')

@section('content')

<div class="flex gap-6" style="height:calc(100vh - 120px);">

    {{-- COLUMNA IZQUIERDA: Productos --}}
    <div class="flex-1 flex flex-col overflow-hidden">

        {{-- Nombre del cliente --}}
        <div style="display:flex; gap:8px;">
            <input type="text" id="customer_name"
                class="px-3 py-2 rounded-lg text-sm outline-none"
                style="border:1px solid #e8e0d0; background:#fafafa; flex:1;"
                placeholder="Nombre del cliente (opcional)">
            <input type="text" id="customer_nit"
                class="px-3 py-2 rounded-lg text-sm outline-none"
                style="border:1px solid #e8e0d0; background:#fafafa; width:140px;"
                placeholder="NIT (opcional)">
        </div>

        {{-- Filtro por categoría --}}
        <div class="flex gap-2 mb-3 flex-wrap">
            <button onclick="filtrarCategoria('all')" id="cat-all"
                    class="px-3 py-1.5 rounded-full text-xs font-semibold"
                    style="background:#c0392b; color:#fff;">
                Todos
            </button>
            @foreach($categories as $category)
            <button onclick="filtrarCategoria({{ $category->id }})" id="cat-{{ $category->id }}"
                    class="px-3 py-1.5 rounded-full text-xs font-semibold"
                    style="background:#f5f0e8; color:#1a0a00;">
                {{ $category->name }}
            </button>
            @endforeach
        </div>

        {{-- Buscador --}}
        <div style="padding:4px 0 8px;">
            <input type="text" id="buscador-productos" placeholder="🔍 Buscar producto..."
                oninput="filtrarBusqueda(this.value)"
                style="width:100%; padding:8px 12px; border:1px solid #e8e0d0; border-radius:8px;
                        font-size:13px; outline:none; background:#fff;">
        </div>

        {{-- Grid de productos con scroll --}}
        <div class="flex-1" style="overflow-y:auto; padding:4px;">
            <div id="productos-grid" style="display:grid; grid-template-columns:repeat(3, 1fr); gap:12px;">
                @foreach($products as $product)
                <div class="producto-card"
                    data-category="{{ $product->category_id }}"
                    data-nombre="{{ strtolower($product->name) }}"
                    onclick="agregarProducto({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }})"
                    style="border:1px solid #e8e0d0; border-radius:12px; overflow:hidden;
                           background:#fff; height:160px; display:flex; flex-direction:column; cursor:pointer;">

                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}"
                            alt="{{ $product->name }}"
                            style="width:100%; height:100px; object-fit:cover; display:block; flex-shrink:0;">
                    @else
                        <div style="width:100%; height:100px; background:#f5f0e8; flex-shrink:0;
                                    display:flex; align-items:center; justify-content:center; font-size:32px;">
                            🍽️
                        </div>
                    @endif

                    <div style="padding:8px 10px; flex:1;">
                        <p style="font-size:12px; font-weight:600; color:#1a0a00; margin:0;
                                  white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                            {{ $product->name }}
                        </p>
                        <p style="font-size:12px; font-weight:700; color:#c0392b; margin:2px 0 0;">
                            Bs. {{ number_format($product->price, 2) }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

    </div>

    {{-- COLUMNA DERECHA: Carrito --}}
    <div style="width:280px; flex-shrink:0;">
        <div class="bg-white rounded-xl p-4 flex flex-col" style="border:0.5px solid #e8e0d0; height:100%;">

            <h3 style="font-size:14px; font-weight:700; color:#1a0a00; margin:0 0 12px;">🛒 Pedido actual</h3>

            <div id="carrito-vacio" style="flex:1; display:flex; flex-direction:column; align-items:center; justify-content:center; color:#aaa;">
                <p style="font-size:28px; margin:0 0 6px;">🍽️</p>
                <p style="font-size:12px; margin:0;">Selecciona productos</p>
            </div>

            <div id="carrito-items" style="flex:1; overflow-y:auto; display:none; gap:6px; flex-direction:column;"></div>

            <div style="padding:10px 0; border-top:1px solid #f0e8d8; margin-top:8px;">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <span style="font-size:14px; font-weight:700; color:#1a0a00;">Total</span>
                    <span style="font-size:18px; font-weight:700; color:#c0392b;">Bs. <span id="total">0.00</span></span>
                </div>
            </div>

            <button onclick="confirmarVenta()"
                    style="width:100%; padding:10px; border-radius:10px; font-size:13px; font-weight:700;
                           background:#c0392b; color:#fff; border:none; cursor:pointer; margin-top:8px;">
                Confirmar Venta
            </button>
            <button onclick="limpiarCarrito()"
                    style="width:100%; padding:8px; border-radius:10px; font-size:13px; font-weight:600;
                           background:#f5f0e8; color:#1a0a00; border:none; cursor:pointer; margin-top:6px;">
                Limpiar
            </button>

        </div>
    </div>
</div>

{{-- Formulario oculto --}}
<form id="form-venta" method="POST" action="{{ route('cajero.orders.cobro') }}">
    @csrf
    <input type="hidden" name="customer_name" id="form-customer">
    <input type="hidden" name="items" id="form-items">
    <input type="hidden" name="total" id="form-total">
    <input type="hidden" name="nit" id="form-nit">
</form>

<script>
let carrito = {};

function agregarProducto(id, nombre, precio) {
    if (carrito[id]) {
        carrito[id].cantidad++;
    } else {
        carrito[id] = { nombre, precio, cantidad: 1 };
    }
    renderCarrito();
}

function cambiarCantidad(id, delta) {
    if (!carrito[id]) return;
    carrito[id].cantidad += delta;
    if (carrito[id].cantidad <= 0) delete carrito[id];
    renderCarrito();
}

function renderCarrito() {
    const items = Object.keys(carrito);
    const carritoVacio = document.getElementById('carrito-vacio');
    const carritoItems = document.getElementById('carrito-items');

    if (items.length === 0) {
        carritoVacio.style.display = 'flex';
        carritoItems.style.display = 'none';
        document.getElementById('total').textContent = '0.00';
        return;
    }

    carritoVacio.style.display = 'none';
    carritoItems.style.display = 'flex';

    let total = 0;
    carritoItems.innerHTML = '';

    items.forEach(id => {
        const item = carrito[id];
        const subtotal = item.precio * item.cantidad;
        total += subtotal;

        const div = document.createElement('div');
        div.style.cssText = 'border:0.5px solid #f0e8d8; border-radius:8px; padding:8px;';
        div.innerHTML = `
            <p style="font-size:12px; font-weight:600; color:#1a0a00; margin:0 0 4px;
                      white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${item.nombre}</p>
            <div style="display:flex; align-items:center; justify-content:space-between;">
                <div style="display:flex; align-items:center; gap:6px;">
                    <button onclick="cambiarCantidad(${id}, -1)"
                            style="width:22px; height:22px; border-radius:50%; background:#fde8e8;
                                   color:#c0392b; border:none; cursor:pointer; font-weight:bold; font-size:14px;">-</button>
                    <span style="font-size:13px;">${item.cantidad}</span>
                    <button onclick="cambiarCantidad(${id}, 1)"
                            style="width:22px; height:22px; border-radius:50%; background:#e8f5e9;
                                   color:#1a6b3c; border:none; cursor:pointer; font-weight:bold; font-size:14px;">+</button>
                </div>
                <span style="font-size:12px; font-weight:700; color:#c0392b;">Bs. ${subtotal.toFixed(2)}</span>
            </div>`;
        carritoItems.appendChild(div);
    });

    document.getElementById('total').textContent = total.toFixed(2);
}

function limpiarCarrito() {
    carrito = {};
    renderCarrito();
}

function confirmarVenta() {
    if (Object.keys(carrito).length === 0) {
        alert('Agrega al menos un producto.');
        return;
    }
    document.getElementById('form-customer').value = document.getElementById('customer_name').value;
    document.getElementById('form-nit').value = document.getElementById('customer_nit').value;
    document.getElementById('form-items').value = JSON.stringify(carrito);
    document.getElementById('form-total').value = document.getElementById('total').textContent;
    document.getElementById('form-venta').submit();
}

function filtrarBusqueda(texto) {
    const termino = texto.toLowerCase().trim();
    document.querySelectorAll('.producto-card').forEach(card => {
        const nombre = card.dataset.nombre || '';
        card.style.display = nombre.includes(termino) ? '' : 'none';
    });
}

function filtrarCategoria(catId) {
    document.querySelectorAll('.producto-card').forEach(card => {
        card.style.display = (catId === 'all' || card.dataset.category == catId) ? '' : 'none';
    });
    document.querySelectorAll('[id^="cat-"]').forEach(btn => {
        btn.style.background = '#f5f0e8';
        btn.style.color = '#1a0a00';
    });
    document.getElementById('cat-' + catId).style.background = '#c0392b';
    document.getElementById('cat-' + catId).style.color = '#fff';
}
</script>

@endsection