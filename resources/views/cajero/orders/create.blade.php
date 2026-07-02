@extends('layouts.app')

@section('title', 'Nueva Venta')

@section('content')

<div class="flex gap-6" style="height:calc(100vh - 120px);">

    {{-- COLUMNA IZQUIERDA: Productos --}}
    <div class="flex-1 flex flex-col overflow-hidden">

        {{-- Nombre del cliente --}}
        <div style="display:flex; gap:8px; align-items:center;">
            <input type="text" id="customer_name"
                class="px-3 py-2 rounded-lg text-sm outline-none"
                style="border:1px solid #e8e0d0; background:#fafafa; flex:1;"
                placeholder="Nombre del cliente (opcional)">

            <input type="text" id="customer_nit" readonly onclick="abrirModalClientes()"
                class="px-3 py-2 rounded-lg text-sm outline-none"
                style="border:1px solid #e8e0d0; background:#fafafa; width:140px; cursor:pointer;"
                placeholder="NIT (click aquí)">

            <button type="button" id="btn-quitar-cliente" onclick="quitarClienteSeleccionado()"
                style="display:none; border:none; background:#fde8e8; color:#c0392b; width:28px; height:28px;
                       border-radius:50%; cursor:pointer; font-weight:bold; flex-shrink:0;">✕</button>
        </div>

        {{-- Filtro por categoría --}}
        <div class="flex gap-2 mb-3 flex-wrap" style="margin-top:10px;">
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
                data-stock="{{ $product->stock }}"
                onclick="{{ $product->stock > 0 ? "agregarProducto({$product->id}, '".addslashes($product->name)."', {$product->price}, {$product->stock})" : '' }}"
                style="border:1px solid #e8e0d0; border-radius:12px; overflow:hidden; position:relative;
                    background:#fff; height:160px; display:flex; flex-direction:column;
                    cursor:{{ $product->stock > 0 ? 'pointer' : 'not-allowed' }};
                    opacity:{{ $product->stock > 0 ? '1' : '0.5' }};">

                @if($product->stock <= 0)
                    <span style="position:absolute; top:6px; right:6px; z-index:2; font-size:10px; font-weight:700;
                                background:#c0392b; color:#fff; padding:2px 8px; border-radius:20px;">
                        AGOTADO
                    </span>
                @elseif($product->stock < 5)
                    <span style="position:absolute; top:6px; right:6px; z-index:2; font-size:10px; font-weight:700;
                                background:#e8a020; color:#fff; padding:2px 8px; border-radius:20px;">
                        ¡Solo {{ $product->stock }}!
                    </span>
                @endif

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
                    <div style="display:flex; align-items:center; justify-content:space-between; margin-top:2px;">
                        <p style="font-size:12px; font-weight:700; color:#c0392b; margin:0;">
                            Bs. {{ number_format($product->price, 2) }}
                        </p>
                        <p style="font-size:11px; font-weight:600; margin:0;
                                color:{{ $product->stock <= 0 ? '#c0392b' : ($product->stock < 5 ? '#e8a020' : '#888') }};">
                            Stock: {{ $product->stock }}
                        </p>
                    </div>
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
    <input type="hidden" name="cliente_id" id="form-cliente-id">
</form>

{{-- ============================= --}}
{{-- MODAL 1: Seleccionar cliente  --}}
{{-- ============================= --}}
<div id="modal-clientes" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.45);
     align-items:center; justify-content:center; z-index:100;">
    <div style="background:#fff; width:360px; max-height:70vh; border-radius:14px; padding:18px;
                display:flex; flex-direction:column;">

        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
            <h3 style="font-size:15px; font-weight:700; color:#1a0a00; margin:0;">Seleccionar cliente</h3>
            <button onclick="cerrarModalClientes()" style="border:none; background:none; font-size:18px; cursor:pointer; color:#888;">✕</button>
        </div>

        <input type="text" id="buscador-clientes" placeholder="🔍 Buscar cliente..."
            oninput="filtrarClientesModal(this.value)"
            style="width:100%; padding:8px 12px; border:1px solid #e8e0d0; border-radius:8px;
                   font-size:13px; outline:none; margin-bottom:10px;">

        <div id="lista-clientes" style="overflow-y:auto; flex:1; min-height:120px;">
            <p style="font-size:12px; color:#999; text-align:center; margin-top:20px;">Cargando...</p>
        </div>

        <button onclick="abrirModalAgregarCliente()"
            style="width:100%; padding:10px; border-radius:10px; font-size:13px; font-weight:700;
                   background:#c0392b; color:#fff; border:none; cursor:pointer; margin-top:12px;">
            + Agregar Cliente
        </button>
    </div>
</div>

{{-- ============================= --}}
{{-- MODAL 2: Agregar cliente      --}}
{{-- ============================= --}}
<div id="modal-agregar-cliente" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55);
     align-items:center; justify-content:center; z-index:200;">
    <div style="background:#fff; width:320px; border-radius:14px; padding:18px;">

        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
            <h3 style="font-size:15px; font-weight:700; color:#1a0a00; margin:0;">Agregar Cliente</h3>
            <button onclick="cerrarModalAgregarCliente()" style="border:none; background:none; font-size:18px; cursor:pointer; color:#888;">✕</button>
        </div>

        <label style="font-size:12px; font-weight:600; color:#1a0a00;">Nombre o Razón Social</label>
        <input type="text" id="nuevo-cliente-nombre" placeholder="Ej: Juan Pérez"
            style="width:100%; padding:8px 10px; border:1px solid #e8e0d0; border-radius:8px;
                   font-size:13px; outline:none; margin:4px 0 12px;">

        <label style="font-size:12px; font-weight:600; color:#1a0a00;">NIT / CI</label>
        <input type="text" id="nuevo-cliente-nit" placeholder="Ej: 1234567"
            style="width:100%; padding:8px 10px; border:1px solid #e8e0d0; border-radius:8px;
                   font-size:13px; outline:none; margin:4px 0 4px;">

        <p id="error-nuevo-cliente" style="color:#c0392b; font-size:12px; margin:2px 0 8px; display:none;"></p>

        <button onclick="guardarClienteNuevo()"
            style="width:100%; padding:10px; border-radius:10px; font-size:13px; font-weight:700;
                   background:#c0392b; color:#fff; border:none; cursor:pointer; margin-top:6px;">
            Guardar
        </button>
    </div>
</div>

<script>
let carrito = {};
let clientesCache = [];

function agregarProducto(id, nombre, precio, stock) {
    if (carrito[id]) {
        if (carrito[id].cantidad >= stock) {
            alert(`Solo hay ${stock} unidades disponibles de "${nombre}".`);
            return;
        }
        carrito[id].cantidad++;
    } else {
        carrito[id] = { nombre, precio, cantidad: 1, stock };
    }
    renderCarrito();
}

function cambiarCantidad(id, delta) {
    if (!carrito[id]) return;
    if (delta > 0 && carrito[id].cantidad >= carrito[id].stock) {
        alert(`Solo hay ${carrito[id].stock} unidades disponibles de "${carrito[id].nombre}".`);
        return;
    }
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

/* ===================== MODAL 1: Seleccionar cliente ===================== */

function abrirModalClientes() {
    document.getElementById('modal-clientes').style.display = 'flex';
    document.getElementById('buscador-clientes').value = '';
    cargarClientes();
}

function cerrarModalClientes() {
    document.getElementById('modal-clientes').style.display = 'none';
}

function cargarClientes() {
    const lista = document.getElementById('lista-clientes');
    lista.innerHTML = '<p style="font-size:12px; color:#999; text-align:center; margin-top:20px;">Cargando...</p>';

    fetch("{{ route('cajero.clientes.index') }}")
        .then(res => res.json())
        .then(data => {
            clientesCache = data;
            renderListaClientes(data);
        })
        .catch(() => {
            lista.innerHTML = '<p style="font-size:12px; color:#c0392b; text-align:center; margin-top:20px;">No se pudo cargar la lista.</p>';
        });
}

function renderListaClientes(clientes) {
    const lista = document.getElementById('lista-clientes');

    if (clientes.length === 0) {
        lista.innerHTML = '<p style="font-size:12px; color:#999; text-align:center; margin-top:20px;">No hay clientes registrados.</p>';
        return;
    }

    lista.innerHTML = '';
    clientes.forEach(cliente => {
        const div = document.createElement('div');
        div.onclick = () => seleccionarCliente(cliente.id, cliente.nombre, cliente.nit);
        div.style.cssText = 'padding:10px; border-bottom:1px solid #f0e8d8; cursor:pointer;';
        div.innerHTML = `
            <p style="font-size:13px; font-weight:600; color:#1a0a00; margin:0;">${cliente.nombre}</p>
            <p style="font-size:12px; color:#888; margin:2px 0 0;">NIT/CI: ${cliente.nit}</p>`;
        div.onmouseenter = () => div.style.background = '#faf5ee';
        div.onmouseleave = () => div.style.background = 'transparent';
        lista.appendChild(div);
    });
}

function filtrarClientesModal(texto) {
    const termino = texto.toLowerCase().trim();
    const filtrados = clientesCache.filter(c =>
        c.nombre.toLowerCase().includes(termino) || c.nit.toLowerCase().includes(termino)
    );
    renderListaClientes(filtrados);
}

function seleccionarCliente(id, nombre, nit) {
    document.getElementById('customer_name').value = nombre;
    document.getElementById('customer_nit').value = nit;
    document.getElementById('form-cliente-id').value = id;
    document.getElementById('customer_name').readOnly = true;
    document.getElementById('btn-quitar-cliente').style.display = 'inline-block';
    cerrarModalClientes();
}

function quitarClienteSeleccionado() {
    document.getElementById('customer_name').value = '';
    document.getElementById('customer_name').readOnly = false;
    document.getElementById('customer_nit').value = '';
    document.getElementById('form-cliente-id').value = '';
    document.getElementById('btn-quitar-cliente').style.display = 'none';
}

/* ===================== MODAL 2: Agregar cliente ===================== */

function abrirModalAgregarCliente() {
    document.getElementById('nuevo-cliente-nombre').value = '';
    document.getElementById('nuevo-cliente-nit').value = '';
    document.getElementById('error-nuevo-cliente').style.display = 'none';
    document.getElementById('modal-agregar-cliente').style.display = 'flex';
}

function cerrarModalAgregarCliente() {
    document.getElementById('modal-agregar-cliente').style.display = 'none';
}

function guardarClienteNuevo() {
    const nombre = document.getElementById('nuevo-cliente-nombre').value.trim();
    const nit = document.getElementById('nuevo-cliente-nit').value.trim();
    const errorEl = document.getElementById('error-nuevo-cliente');
    errorEl.style.display = 'none';

    if (!nombre || !nit) {
        errorEl.textContent = 'Nombre y NIT/CI son obligatorios.';
        errorEl.style.display = 'block';
        return;
    }

    const token = document.querySelector('#form-venta input[name="_token"]').value;

    fetch("{{ route('cajero.clientes.store') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json'
        },
        body: JSON.stringify({ nombre, nit })
    })
    .then(async res => {
        const data = await res.json();
        if (!res.ok) {
            const msg = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Error al guardar.');
            throw new Error(msg);
        }
        return data;
    })
    .then(cliente => {
        cerrarModalAgregarCliente();
        seleccionarCliente(cliente.id, cliente.nombre, cliente.nit);
    })
    .catch(err => {
        errorEl.textContent = err.message;
        errorEl.style.display = 'block';
    });
}
</script>

@endsection