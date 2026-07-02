@extends('layouts.app')

@section('title', 'Editar Categoría')

@section('content')

<div class="flex items-center justify-between mb-6">
    <h3 class="text-lg font-bold" style="color:#1a0a00;">Editar Categoría</h3>
    <a href="{{ route('admin.categories.index') }}"
       class="text-sm font-semibold" style="color:#c0392b;">
        ← Volver
    </a>
</div>

<div class="bg-white rounded-xl p-6" style="border:0.5px solid #e8e0d0;">
    <form method="POST" action="{{ route('admin.categories.update', $category) }}">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-sm font-semibold mb-1" style="color:#1a0a00;">
                Nombre de la categoría
            </label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}"
                   class="w-full px-4 py-2 rounded-lg text-sm"
                   style="border:1px solid #e8e0d0;">
            @error('name')
                <p class="text-xs mt-1" style="color:#c0392b;">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
                class="px-4 py-2 rounded-lg text-sm font-semibold"
                style="background:#c0392b; color:#fff;">
            Guardar Cambios
        </button>
    </form>
</div>

@endsection