<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tropical Grill & Bar — @yield('title', 'Panel')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-amber-50 font-sans">

<div class="flex min-h-screen">

    {{-- SIDEBAR --}}
    <aside class="w-64 flex flex-col" style="background:#1a0a00;">

        {{-- Logo --}}
        <div class="px-6 py-5" style="border-bottom:1px solid #3d1f00;">
            <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('cajero.dashboard') }}"> 
                <img src="{{ asset('images/logo.webp') }}" alt="Tropical Grill" class="h-14 w-auto">
            </a>
            <div class="flex items-center gap-2 mt-3">
                <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold"
                     style="background:#2d1200; color:#e8a020; border:1px solid #e8a020;">
                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                </div>
                <div>
                    <p class="text-xs font-medium" style="color:#ffffff;">{{ Auth::user()->name }}</p>
                    <span class="text-xs px-2 py-0.5 rounded-full"
                          style="{{ Auth::user()->role === 'admin' ? 'background:#c0392b; color:#fff;' : 'background:#1a6b3c; color:#fff;' }}">
                        {{ ucfirst(Auth::user()->role) }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Navegación --}}
        <nav class="flex-1 px-4 py-6 space-y-1">

            @if(Auth::user()->role === 'admin')
                <p class="text-xs font-semibold uppercase tracking-widest mb-3" style="color:#7a4a2a;">Administración</p>

                <a href="{{ route('admin.users.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg transition"
                   style="{{ request()->routeIs('admin.users.*') ? 'background:#c0392b; color:#fff;' : 'color:#e8c9a0;' }}">
                     Empleados
                </a>

                <a href="{{ route('admin.categories.index') }}"
                class="flex items-center gap-3 px-3 py-2 rounded-lg transition"
                style="{{ request()->routeIs('admin.categories.*') ? 'background:#c0392b; color:#fff;' : 'color:#e8c9a0;' }}">
                     Categoría
                </a>

                <a href="{{ route('admin.products.index') }}"
                class="flex items-center gap-3 px-3 py-2 rounded-lg transition"
                style="{{ request()->routeIs('admin.products.*') ? 'background:#c0392b; color:#fff;' : 'color:#e8c9a0;' }}">
                     Menú
                </a>

                <a href="{{ route('admin.reports') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg transition"
                   style="{{ request()->routeIs('admin.reports') ? 'background:#c0392b; color:#fff;' : 'color:#e8c9a0;' }}">
                     Reportes
                </a>

                <a href="{{ route('admin.historial') }}"
                    class="flex items-center gap-3 px-3 py-2 rounded-lg transition"
                    style="{{ request()->routeIs('admin.historial') ? 'background:#c0392b; color:#fff;' : 'color:#e8c9a0;' }}">
                        📋 Historial
                 </a>

                <a href="{{ route('admin.settings.edit') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg transition"
                   style="{{ request()->routeIs('admin.settings.*') ? 'background:#c0392b; color:#fff;' : 'color:#e8c9a0;' }}">
                    ⚙️ Configuración
                </a>

            @elseif(Auth::user()->role === 'cajero')
                <p class="text-xs font-semibold uppercase tracking-widest mb-3" style="color:#7a4a2a;">Caja</p>

                <a href="{{ route('cajero.orders.create') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg transition"
                   style="{{ request()->routeIs('cajero.orders.create') ? 'background:#1a6b3c; color:#fff;' : 'color:#e8c9a0;' }}">
                    🛒 Nueva Venta
                </a>

                <a href="{{ route('cajero.orders.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg transition"
                   style="{{ request()->routeIs('cajero.orders.*') ? 'background:#1a6b3c; color:#fff;' : 'color:#e8c9a0;' }}">
                    📋 Historial
                </a>
            @endif

        </nav>

        {{-- Cerrar sesión --}}
        <div class="px-4 py-4" style="border-top:1px solid #3d1f00;">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 rounded-lg transition"
                        style="color:#e87060;">
                    🚪 Cerrar sesión
                </button>
            </form>
        </div>

    </aside>

    {{-- CONTENIDO PRINCIPAL --}}
    <div class="flex-1 flex flex-col">


        <div class="px-8 pt-4">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded mb-4">
                    ✅ {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded mb-4">
                    ❌ {{ session('error') }}
                </div>
            @endif
        </div>

        <main class="flex-1 px-8 py-6">
            @yield('content')
        </main>

    </div>
</div>

</body>
</html>