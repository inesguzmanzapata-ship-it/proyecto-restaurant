@extends('layouts.app')

@section('title', 'Nueva Categoría')

@section('content')

<div class="max-w-lg">

    <a href="{{ route('admin.categories.index') }}"
       class="text-sm font-medium mb-6 inline-block"
       style="color:#c0392b;">
        ← Volver a Categorías
    </a>

    <div class="bg-white rounded-xl p-8" style="border:0.5px solid #e8e0d0;">

        <h3 class="text-lg font-bold mb-6" style="color:#1a0a00;">Nueva Categoría</h3>

        <form method="POST" action="{{ route('admin.categories.store') }}">
            @csrf

            <div class="mb-6">
                <label class="block text-sm font-medium mb-1.5" style="color:#1a0a00;">
                    Nombre de la categoría
                </label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full px-4 py-2.5 rounded-lg text-sm outline-none"
                       style="border:1px solid #e8e0d0; background:#fafafa;"
                       placeholder="Ej: Platos principales, Bebidas, Postres">
                @error('name')
                    <p class="text-xs mt-1" style="color:#c0392b;">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3">
                <button type="submit"
                        class="flex-1 py-2.5 rounded-lg text-sm font-bold"
                        style="background:#c0392b; color:#fff;">
                    Guardar Categoría
                </button>
                <a href="{{ route('admin.categories.index') }}"
                   class="flex-1 py-2.5 rounded-lg text-sm font-bold text-center"
                   style="background:#f5f0e8; color:#1a0a00;">
                    Cancelar
                </a>
            </div>

        </form>
    </div>
</div>

@endsection