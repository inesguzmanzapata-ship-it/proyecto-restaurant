@extends('layouts.app')

@section('title', 'Platos y Bebidas')

@section('content')

<div class="flex items-center justify-between mb-6">
    <h3 class="text-lg font-bold" style="color:#1a0a00;">Menu</h3>
    <a href="{{ route('admin.products.create') }}"
       class="px-4 py-2 rounded-lg text-sm font-semibold"
       style="background:#c0392b; color:#fff;">
        + Nuevo Producto
    </a>
</div>

<div class="bg-white rounded-xl overflow-hidden" style="border:0.5px solid #e8e0d0;">
    <table class="w-full text-sm">
        <thead>
            <tr style="background:#f5f0e8;">
                <th class="text-left px-6 py-3 font-semibold" style="color:#1a0a00;">#</th>
                <th class="text-left px-6 py-3 font-semibold" style="color:#1a0a00;">Foto</th>
                <th class="text-left px-6 py-3 font-semibold" style="color:#1a0a00;">Nombre</th>
                <th class="text-left px-6 py-3 font-semibold" style="color:#1a0a00;">Categoría</th>
                <th class="text-left px-6 py-3 font-semibold" style="color:#1a0a00;">Precio</th>
                <th class="text-left px-6 py-3 font-semibold" style="color:#1a0a00;">Stock</th>  
                <th class="text-left px-6 py-3 font-semibold" style="color:#1a0a00;">Disponible</th>
                <th class="text-left px-6 py-3 font-semibold" style="color:#1a0a00;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr class="align-middle" style="border-top:0.5px solid #f0e8d8;">
                <td class="px-6 py-4" style="color:#555; vertical-align: middle;">{{ $loop->iteration }}</td>
                
                <td class="px-6 py-4" style="vertical-align: middle;">
                   @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}"
                             alt="{{ $product->name }}"
                             class="object-cover rounded-lg"
                             style="width: 60px; height: 60px; min-width: 60px; min-height: 60px; border:1px solid #e8e0d0;">
                    @else
                        <div class="rounded-lg flex items-center justify-center text-xl"
                             style="background:#f5f0e8; width: 60px; height: 60px;">
                            🍽️
                        </div>
                    @endif
                </td>
                
                <td class="px-6 py-4 font-medium" style="color:#1a0a00; vertical-align: middle;">{{ $product->name }}</td>
                <td class="px-6 py-4" style="color:#555; vertical-align: middle;">{{ $product->category->name ?? '—' }}</td>
                <td class="px-6 py-4 font-semibold" style="color:#1a0a00; vertical-align: middle;">Bs. {{ number_format($product->price, 2) }}</td>
                <td class="px-6 py-4" style="vertical-align: middle;">
                    <span class="font-semibold"
                        style="{{ $product->stock <= 0 ? 'color:#c0392b;' : ($product->stock < 5 ? 'color:#e8a020;' : 'color:#1a0a00;') }}">
                        {{ $product->stock }}
                    </span>
                    @if($product->stock <= 0)
                        <span class="text-xs px-2 py-0.5 rounded-full ml-1" style="background:#fde8e8; color:#c0392b;">Agotado</span>
                    @elseif($product->stock < 5)
                        <span class="text-xs px-2 py-0.5 rounded-full ml-1" style="background:#fff3e0; color:#e8a020;">Bajo</span>
                    @endif
                </td> 
                
                <td class="px-6 py-4" style="vertical-align: middle;">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold inline-block"
                          style="{{ $product->available ? 'background:#e8f5e9; color:#1a6b3c;' : 'background:#fde8e8; color:#c0392b;' }}">
                        {{ $product->available ? 'Disponible' : 'No disponible' }}
                    </span>
                </td>
                
                <td class="px-6 py-4" style="vertical-align: middle;">
                    <div class="flex items-center gap-3">
                        <a href="{{ route('admin.products.edit', $product) }}"
                           class="text-xs font-semibold px-3 py-1 rounded-lg"
                           style="background:#fff3e0; color:#e8a020; border:1px solid #e8a020;">
                            Editar
                        </a>
                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                              onsubmit="return confirm('¿Eliminar este producto?')"
                              class="margin-0 padding-0 inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="text-xs font-semibold px-3 py-1 rounded-lg"
                                    style="background:#fde8e8; color:#c0392b; border:1px solid #c0392b;">
                                Eliminar
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-6 py-8 text-center" style="color:#aaa;">
                    No hay productos registrados aún.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection