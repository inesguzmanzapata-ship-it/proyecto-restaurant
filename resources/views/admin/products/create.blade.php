@extends('layouts.app')

@section('title', 'Nuevo Producto')

@section('content')

<div class="max-w-lg">

    <a href="{{ route('admin.products.index') }}"
       class="text-sm font-medium mb-6 inline-block"
       style="color:#c0392b;">
        ← Volver a Platos y Bebidas
    </a>

    <div class="bg-white rounded-xl p-8" style="border:0.5px solid #e8e0d0;">

        <h3 class="text-lg font-bold mb-6" style="color:#1a0a00;">Nuevo Plato o Bebida</h3>

        <form method="POST" action="{{ route('admin.products.store') }}"
              enctype="multipart/form-data">
            @csrf

            {{-- Nombre --}}
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1.5" style="color:#1a0a00;">
                    Nombre
                </label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full px-4 py-2.5 rounded-lg text-sm outline-none"
                       style="border:1px solid #e8e0d0; background:#fafafa;"
                       placeholder="Ej: Pollo a la parrilla">
                @error('name')
                    <p class="text-xs mt-1" style="color:#c0392b;">{{ $message }}</p>
                @enderror
            </div>

            {{-- Categoría --}}
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1.5" style="color:#1a0a00;">
                    Categoría
                </label>
                <select name="category_id" required
                        class="w-full px-4 py-2.5 rounded-lg text-sm outline-none"
                        style="border:1px solid #e8e0d0; background:#fafafa;">
                    <option value="">-- Selecciona una categoría --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="text-xs mt-1" style="color:#c0392b;">{{ $message }}</p>
                @enderror
            </div>

            {{-- Precio --}}
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1.5" style="color:#1a0a00;">
                    Precio (Bs.)
                </label>
                <input type="number" name="price" value="{{ old('price') }}" required
                       step="0.01" min="0"
                       class="w-full px-4 py-2.5 rounded-lg text-sm outline-none"
                       style="border:1px solid #e8e0d0; background:#fafafa;"
                       placeholder="Ej: 35.00">
                @error('price')
                    <p class="text-xs mt-1" style="color:#c0392b;">{{ $message }}</p>
                @enderror
            </div>

            {{-- Stock --}}
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1.5" style="color:#1a0a00;">
                    Stock disponible
                </label>
                <input type="number" name="stock" value="{{ old('stock', 0) }}" required
                    step="1" min="0"
                    class="w-full px-4 py-2.5 rounded-lg text-sm outline-none"
                    style="border:1px solid #e8e0d0; background:#fafafa;"
                    placeholder="Ej: 20">
                @error('stock')
                    <p class="text-xs mt-1" style="color:#c0392b;">{{ $message }}</p>
                @enderror
            </div>

            {{-- Foto --}}
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1.5" style="color:#1a0a00;">
                    Foto del producto
                </label>
                <input type="file" name="image" accept="image/*"
                       class="w-full px-4 py-2.5 rounded-lg text-sm outline-none"
                       style="border:1px solid #e8e0d0; background:#fafafa;">
                @error('image')
                    <p class="text-xs mt-1" style="color:#c0392b;">{{ $message }}</p>
                @enderror
            </div>

            {{-- Disponible --}}
            <div class="mb-6">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="available" value="1"
                           {{ old('available', '1') ? 'checked' : '' }}
                           style="accent-color:#c0392b; width:16px; height:16px;">
                    <span class="text-sm font-medium" style="color:#1a0a00;">
                        Disponible en el menú
                    </span>
                </label>
            </div>

            {{-- Botones --}}
            <div class="flex gap-3">
                <button type="submit"
                        class="flex-1 py-2.5 rounded-lg text-sm font-bold"
                        style="background:#c0392b; color:#fff;">
                    Guardar Producto
                </button>
                <a href="{{ route('admin.products.index') }}"
                   class="flex-1 py-2.5 rounded-lg text-sm font-bold text-center"
                   style="background:#f5f0e8; color:#1a0a00;">
                    Cancelar
                </a>
            </div>

        </form>
    </div>
</div>

@endsection